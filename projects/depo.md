[← Berkant Polat](../README.md)

# Depo

A warehouse system for teams that take parts and materials out to boats. Admins work on a desktop, staff on their phones.

Laravel 12 · Vue 3 · Inertia · MySQL · jsQR · Private repository

<picture><source media="(prefers-reduced-motion: reduce) and (max-width: 600px)" srcset="https://raw.githubusercontent.com/berkantplt/berkantplt/main/assets/depo-mobile-still.webp"><source media="(prefers-reduced-motion: reduce)" srcset="https://raw.githubusercontent.com/berkantplt/berkantplt/main/assets/depo-still.webp"><source media="(max-width: 600px)" srcset="https://raw.githubusercontent.com/berkantplt/berkantplt/main/assets/depo-mobile.webp"><img src="https://raw.githubusercontent.com/berkantplt/berkantplt/main/assets/depo.webp" width="100%" alt="A phone scans a product's QR code. Three boxes are recorded for a boat, then fly from the warehouse dock onto its deck while the stock number on the floor counts down from 24 to 21."></picture>

## Two people, one box

Two workers save the last box at the same moment. Without protection both requests read "1 left", both succeed, and the stock is wrong from then on.

<picture><source media="(prefers-reduced-motion: reduce) and (max-width: 600px)" srcset="https://raw.githubusercontent.com/berkantplt/berkantplt/main/assets/depo-lock-mobile-still.webp"><source media="(prefers-reduced-motion: reduce)" srcset="https://raw.githubusercontent.com/berkantplt/berkantplt/main/assets/depo-lock-still.webp"><source media="(max-width: 600px)" srcset="https://raw.githubusercontent.com/berkantplt/berkantplt/main/assets/depo-lock-mobile.webp"><img src="https://raw.githubusercontent.com/berkantplt/berkantplt/main/assets/depo-lock.webp" width="100%" alt="Two phones, Ali and Ayşe, save the same last box. Ali’s request locks the row with a padlock while Ayşe’s waits. The stock goes from 1 to 0, the lock opens, and Ayşe’s phone shows that no stock is left."></picture>

The first request locks the product row. The second one waits, then reads the new number and gets a clear message instead of a negative stock. The usage record and the stock change are in one transaction, so there is never one without the other.

```php
DB::transaction(function () {
    $product = Product::lockForUpdate()->findOrFail($id);
    // category check, stock check, usage record
    $product->decrement('quantity', $quantity);
});
```

## A finished job moves the stock

Admins hand out tasks and staff finish them on the phone. What happens next depends on the type of task:

| Task | Stock | Place |
| :-- | :-- | :-- |
| Consume | goes down | stays |
| Lost | goes down | stays |
| Move | stays | from one dock to another |
| Put away, drop | stays | to the target dock |

A move is refused if the product is no longer at the dock the task says it is. Lost and damaged goods reported by staff leave the stock only when an admin confirms.

## A camera is the only hardware

Products, docks and boats all have QR codes. The scanner runs in the browser: Android phones use the reader built into Chrome, other phones decode the camera picture with jsQR. It can switch cameras, zoom and turn on the light, because warehouses are dark and labels are small.

The app can be installed from the browser, and shows its own offline page when the connection drops.

## Everyone sees their own part

Staff can record usage only for the product categories they are authorised for. Admins see every movement: who took what, how much, from which dock and for which boat.
