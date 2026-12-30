[← Berkant Polat](../README.md)

# Space Jump

An iOS arcade game in Swift and SpriteKit. Bounce from portal to portal, shoot drones, collect coins, climb. Four themes, three power-ups, Turkish and English.

<picture><source media="(prefers-reduced-motion: reduce) and (max-width: 600px)" srcset="https://raw.githubusercontent.com/berkantplt/berkantplt/main/assets/space-jump-mobile-still.webp"><source media="(prefers-reduced-motion: reduce)" srcset="https://raw.githubusercontent.com/berkantplt/berkantplt/main/assets/space-jump-still.webp"><source media="(max-width: 600px)" srcset="https://raw.githubusercontent.com/berkantplt/berkantplt/main/assets/space-jump-mobile.webp"><img src="https://raw.githubusercontent.com/berkantplt/berkantplt/main/assets/space-jump.webp" width="100%" alt="Four themes of Space Jump side by side. In each one a rocket climbs from portal to portal, collects coins and shoots a drone: a blue planet, a circuit city, a neon grid and burning rocks."></picture>

## One square root saved the gold portal

Gravity almost doubles on the way up. The gold portal launched you at a fixed speed, so its lift shrank from 645 points at the start to 344 near the top. A normal portal gives 254 there, so gold hardly felt special any more.

Jump height depends on speed squared. If gravity grows by some factor, the launch speed has to grow by the square root of that factor to reach the same height.

```swift
static func superBoostSpeed(difficulty: CGFloat) -> CGFloat {
    superBoostSpeed * sqrt(1.0 + difficulty * gravityRamp)
}
```

<picture><source media="(max-width: 600px)" srcset="https://raw.githubusercontent.com/berkantplt/berkantplt/main/assets/space-jump-gold-mobile.webp"><img src="https://raw.githubusercontent.com/berkantplt/berkantplt/main/assets/space-jump-gold.webp" width="100%" alt="Line chart of how high each portal lifts you from the start to 1,400 metres. The gold portal now stays at 645. Before the fix it fell to 344. The normal portal rises slightly from 227 to 254."></picture>

## Daily rewards without a server

The game has no accounts and no server, so the phone's own clock decides when a new day starts, and anyone can move that clock. The game compares it with the time that has really passed since the phone was switched on. If the calendar has moved more than two hours further than that, no reward is given. Moving the clock back earns nothing and breaks nothing.

The first version counted only the time the phone was awake. A phone left asleep overnight looked like a cheat, and the most ordinary player, one who plays in the evening and comes back in the morning, never got a new day. Counting sleep fixed it.

## Rules you can test without starting the game

Difficulty, physics, prices, daily streaks and the clock check live in plain Swift files that know nothing about SpriteKit. That is what the 159 tests run against.

<sub>Animated from the game's own artwork and physics constants.</sub>
