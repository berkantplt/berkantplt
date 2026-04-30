<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::orderBy('poster_id')->get();

        return view('admin.projects.index', compact('projects'));
    }

    public function create()
    {
        $suggestedPosterId = Project::nextPosterId();

        return view('admin.projects.create', compact('suggestedPosterId'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'poster_id' => ['nullable', 'string', 'max:20', 'unique:projects,poster_id'],
            'name' => ['required', 'string', 'max:255'],
            'team_name' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $data['poster_id'] = trim($data['poster_id'] ?? '') !== ''
            ? $data['poster_id']
            : Project::nextPosterId();

        Project::create($data);

        return redirect()->route('admin.projects.index')->with('status', 'Proje başarıyla eklendi.');
    }

    public function edit(Project $project)
    {
        return view('admin.projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $data = $request->validate([
            'poster_id' => ['required', 'string', 'max:20', Rule::unique('projects', 'poster_id')->ignore($project->id)],
            'name' => ['required', 'string', 'max:255'],
            'team_name' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $project->update($data);

        return redirect()->route('admin.projects.index')->with('status', 'Proje güncellendi.');
    }

    public function destroy(Project $project)
    {
        $project->delete();

        return redirect()->route('admin.projects.index')->with('status', 'Proje silindi.');
    }

    public function importForm()
    {
        return view('admin.projects.import');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'max:5120', 'mimes:xlsx,xls,csv,txt'],
        ]);

        try {
            $spreadsheet = IOFactory::load($request->file('file')->getRealPath());
        } catch (\Throwable $e) {
            return back()->withErrors(['file' => 'Dosya okunamadı: ' . $e->getMessage()]);
        }

        $rows = $spreadsheet->getActiveSheet()->toArray(null, true, true, false);

        if (count($rows) < 2) {
            return back()->withErrors(['file' => 'Dosyada veri bulunamadı (en az 1 başlık + 1 veri satırı gerekli).']);
        }

        $header = array_map(fn ($h) => $this->normalizeHeader((string) $h), $rows[0]);
        $columnMap = [
            'poster_id' => ['poster_id', 'kod', 'id', 'proje_kodu', 'proje_id', 'poster_kodu'],
            'name' => ['name', 'ad', 'baslik', 'proje_adi', 'proje_basligi', 'duzenlenmis_son_proje_basligi', 'isim'],
            'team_name' => ['team_name', 'takim', 'takim_adi', 'ekip', 'ogrenci'],
            'description' => ['description', 'aciklama', 'detay'],
        ];

        $indices = [];
        foreach ($columnMap as $field => $aliases) {
            $idx = false;
            foreach ($aliases as $alias) {
                $found = array_search($alias, $header, true);
                if ($found !== false) {
                    $idx = $found;
                    break;
                }
            }
            $indices[$field] = $idx;
        }

        if ($indices['name'] === false) {
            return back()->withErrors(['file' => 'Dosyada proje adı sütunu bulunamadı. Beklenen başlık: "name", "proje adı" veya "düzenlenmiş son proje başlığı".']);
        }

        $inserted = 0;
        $skipped = [];
        $seenPosterIds = [];

        DB::transaction(function () use ($rows, $indices, &$inserted, &$skipped, &$seenPosterIds) {
            for ($i = 1; $i < count($rows); $i++) {
                $row = $rows[$i];
                $rowNumber = $i + 1;

                $name = $indices['name'] !== false ? trim((string) ($row[$indices['name']] ?? '')) : '';
                if ($name === '') {
                    if (array_filter($row, fn ($v) => trim((string) $v) !== '')) {
                        $skipped[] = "Satır {$rowNumber}: Proje adı boş.";
                    }
                    continue;
                }

                $posterId = $indices['poster_id'] !== false ? trim((string) ($row[$indices['poster_id']] ?? '')) : '';

                if ($posterId === '') {
                    $posterId = Project::nextPosterId();
                    while (in_array($posterId, $seenPosterIds, true)) {
                        $num = (int) substr($posterId, 1) + 1;
                        $posterId = 'P' . str_pad((string) $num, 3, '0', STR_PAD_LEFT);
                    }
                }

                if (in_array($posterId, $seenPosterIds, true) || Project::where('poster_id', $posterId)->exists()) {
                    $skipped[] = "Satır {$rowNumber}: {$posterId} zaten kullanılıyor.";
                    continue;
                }

                $teamName = $indices['team_name'] !== false ? trim((string) ($row[$indices['team_name']] ?? '')) : '';
                $description = $indices['description'] !== false ? trim((string) ($row[$indices['description']] ?? '')) : '';

                Project::create([
                    'poster_id' => $posterId,
                    'name' => mb_substr($name, 0, 255),
                    'team_name' => $teamName !== '' ? mb_substr($teamName, 0, 255) : null,
                    'description' => $description !== '' ? $description : null,
                ]);

                $seenPosterIds[] = $posterId;
                $inserted++;
            }
        });

        $msg = "{$inserted} proje eklendi.";
        if ($skipped) {
            $previewCount = min(5, count($skipped));
            $preview = array_slice($skipped, 0, $previewCount);
            $msg .= " " . count($skipped) . " satır atlandı: " . implode(' / ', $preview);
            if (count($skipped) > $previewCount) {
                $msg .= " (+" . (count($skipped) - $previewCount) . " daha)";
            }
        }

        return redirect()->route('admin.projects.index')->with('status', $msg);
    }

    public function importTemplate(): StreamedResponse
    {
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="proje-yukleme-sablonu.csv"',
        ];

        return response()->stream(function () {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['poster_id', 'name', 'team_name', 'description']);
            fputcsv($out, ['P001', 'Örnek Proje 1', 'Takım A', 'Açıklama (opsiyonel)']);
            fputcsv($out, ['', 'Kodsuz proje (otomatik atanır)', '', '']);
            fclose($out);
        }, 200, $headers);
    }

    private function normalizeHeader(string $h): string
    {
        $h = trim($h);
        $h = str_replace(['İ', 'I'], ['i', 'i'], $h);
        $h = mb_strtolower($h, 'UTF-8');
        $h = strtr($h, ['ı' => 'i', 'ğ' => 'g', 'ü' => 'u', 'ş' => 's', 'ö' => 'o', 'ç' => 'c']);
        $h = preg_replace('/[\s\-]+/', '_', $h);
        return $h;
    }
}
