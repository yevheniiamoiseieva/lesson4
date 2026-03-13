# Practical Work — Module 2, Lesson 1
**Topic:** OOP Basics: classes, objects

---

## Overview
A single-file mini rental platform (`rental_demo.php`) that demonstrates four OOP stages using hardcoded data, no database.

---

## File
```
rental_demo.php
```

---

## Stages

### Stage 1 — Rental Listing class
- **Class:** `RentalListing`
- **Properties:** `name`, `address`, `pricePerNight`, `maxGuests`
- **Method:** `describe()` — returns a short text summary
- Two objects created: an apartment in Kyiv and a house by the sea

### Stage 2 — Booking class & cost calculation
- **Class:** `Booking`
- **Properties:** `id`, `guestName`, `checkInDate`, `nights`, `pricePerNight`
- **Constructor** saves all booking data
- **Method:** `totalCost()` — returns `nights × pricePerNight`
- Two bookings created with different night counts, output in HTML

### Stage 3 — Simple cost report
- **Function:** `bookingReport(array $bookings): array`
- Accepts an array of `Booking` objects and returns:
    - `count` — total number of bookings
    - `total` — sum of all booking costs
    - `average` — average cost per booking
- Output in HTML block with "Усього бронювань / Загальна сума / Середня вартість"

> The report logic lives in a standalone utility function — the cleaner choice when it works with multiple objects from the outside rather than belonging to a single instance.

### Stage 4 — Clone & variation
- Base listing: studio apartment (`RentalListing`)
- Copy created with `clone`, then modified (name + price)
- Both shown in HTML with a note on what changed

---

## How to run
Any PHP 8.x server (e.g. `php -S localhost:8000`), then open `rental_demo.php` in the browser.