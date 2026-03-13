<?php

class RentalListing
{
    public string $name;
    public string $address;
    public float  $pricePerNight;
    public int    $maxGuests;

    public function __construct(
        string $name,
        string $address,
        float  $pricePerNight,
        int    $maxGuests
    ) {
        $this->name          = $name;
        $this->address       = $address;
        $this->pricePerNight = $pricePerNight;
        $this->maxGuests     = $maxGuests;
    }

    public function describe(): string
    {
        return "{$this->name}, {$this->address}, "
            . number_format($this->pricePerNight, 0, '.', ' ')
            . " грн/ніч, до {$this->maxGuests} гостей";
    }
}

class Booking
{
    public string $id;
    public string $guestName;
    public string $checkInDate;
    public int    $nights;
    public float  $pricePerNight;

    public function __construct(
        string $id,
        string $guestName,
        string $checkInDate,
        int    $nights,
        float  $pricePerNight
    ) {
        $this->id            = $id;
        $this->guestName     = $guestName;
        $this->checkInDate   = $checkInDate;
        $this->nights        = $nights;
        $this->pricePerNight = $pricePerNight;
    }

    public function totalCost(): float
    {
        return $this->nights * $this->pricePerNight;
    }
}

function bookingReport(array $bookings): array
{
    $total = 0.0;

    foreach ($bookings as $booking) {
        $total += $booking->totalCost();
    }

    $count   = count($bookings);
    $average = $count > 0 ? $total / $count : 0.0;

    return [
        'count'   => $count,
        'total'   => $total,
        'average' => $average,
    ];
}

$listing1 = new RentalListing('Квартира в центрі Києва', 'вул. Хрещатик, 1', 2500, 4);
$listing2 = new RentalListing('Будинок біля моря',       'вул. Морська, 12',  5500, 8);

$booking1 = new Booking('BR-101', 'Іван',  '2025-07-01', 3, $listing1->pricePerNight);
$booking2 = new Booking('BR-102', 'Марія', '2025-07-05', 5, $listing2->pricePerNight);

$bookings = [$booking1, $booking2];

$report = bookingReport($bookings);

$baseStudio  = new RentalListing('Студія на Подолі', 'вул. Сагайдачного, 5', 1800, 2);
$cloneStudio = clone $baseStudio;
$cloneStudio->name          = 'Студія на Подолі (оновлене оголошення)';
$cloneStudio->pricePerNight = 1900;

?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Міні-система оренди</title>
</head>
<body>

<h1>Міні-система оренди</h1>

<h2>Оголошення оренди (етап 1):</h2>
<ul>
    <li><?= $listing1->describe() ?></li>
    <li><?= $listing2->describe() ?></li>
</ul>

<h2>Бронювання (етап 2):</h2>
<ul>
    <?php foreach ($bookings as $b): ?>
        <li>
            Бронь <?= $b->id ?> для <?= $b->guestName ?>,
            <?= $b->nights ?> ночі,
            до сплати <?= number_format($b->totalCost(), 0, '.', ' ') ?> грн
        </li>
    <?php endforeach; ?>
</ul>

<h2>Короткий звіт (етап 3):</h2>
<ul>
    <li>Усього бронювань: <?= $report['count'] ?></li>
    <li>Загальна сума: <?= number_format($report['total'],   0, '.', ' ') ?> грн</li>
    <li>Середня вартість: <?= number_format($report['average'], 0, '.', ' ') ?> грн</li>
</ul>

<h2>Оголошення та його варіація (етап 4):</h2>
<ul>
    <li>Оригінал: <?= $baseStudio->describe() ?></li>
    <li>Нова версія: <?= $cloneStudio->describe() ?></li>
</ul>
<p>
    <em>Відмінності копії від оригіналу:
        назва змінена на «<?= $cloneStudio->name ?>»,
        ціна збільшена з <?= number_format($baseStudio->pricePerNight, 0) ?> до
        <?= number_format($cloneStudio->pricePerNight, 0) ?> грн/ніч.</em>
</p>

</body>
</html>