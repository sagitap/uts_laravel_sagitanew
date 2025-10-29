@extends('layouts.app')

@section('title','Dashboard')

@section('content')
<style>
/* ✅ Animasi baris tabel */
.table-row-anim {
    opacity: 0;
    transform: translateX(-15px);
    animation: rowFade 0.8s ease-out forwards;
}

@keyframes rowFade {
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

/* ✅ Delay agar baris muncul satu per satu */
.row-delay-1 { animation-delay: .2s }
.row-delay-2 { animation-delay: .4s }
.row-delay-3 { animation-delay: .6s }
.row-delay-4 { animation-delay: .8s }
.row-delay-5 { animation-delay: 1s }

.dashboard-title {
    font-size: 28px;
    font-weight: 700;
    color: #d63384;
    text-align: center;
    margin-bottom: 20px;
    text-shadow: 0px 2px 5px rgba(255, 102, 178, 0.3);
}

/* ✅ Animasi Fade In */
.fade-in {
    opacity: 0;
    transform: translateY(25px);
    animation: fadeInUp 0.9s ease-out forwards;
}

@keyframes fadeInUp {
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* ✅ Delay untuk animasi berurutan */
.delay-1 { animation-delay: .2s; }
.delay-2 { animation-delay: .4s; }
.delay-3 { animation-delay: .6s; }

.stats-card {
    border-radius: 18px;
    padding: 25px;
    text-align: center;
    background: #ffffff;
    border: none;
    transition: 0.3s;
    box-shadow: 0 5px 15px rgba(255, 102, 178, 0.2);
}

.stats-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 10px 25px rgba(255, 102, 178, 0.35);
}

.stats-number {
    font-size: 38px;
    font-weight: 800;
    color: #cc0077;
}

.stats-label {
    font-size: 17px;
    font-weight: 600;
    color: #ff3f8b;
}

.cute-gif {
    width: 75px;
    margin-bottom: 12px;
}

table tbody tr:hover {
    background: #ffe0f1 !important;
    transition: 0.3s ease;
}

.table thead {
    background-color: #ff9ac4;
    color: white;
}


</style>

<div class="dashboard-title fade-in delay-1">
    ✨ Dashboard Perpustakaan ✨
</div>


<div class="row justify-content-center g-4">

    <div class="col-md-4">
        <div class="stats-card fade-in delay-1">
            <img src="https://media.tenor.com/IHq73F3wYBMAAAAi/cute-cat.gif" class="cute-gif">
            <div class="stats-number">{{ $totalBooks }}</div>
            <div class="stats-label">Total Buku</div>
        </div>
    </div>

    <div class="col-md-4">
       <div class="stats-card fade-in delay-2">
            <img src="https://media.tenor.com/mGMqrc1dSL4AAAAi/cute-cats.gif" class="cute-gif">
            <div class="stats-number">{{ $totalCategories }}</div>
            <div class="stats-label">Kategori</div>
        </div>
    </div>

    <div class="col-md-4">
<div class="stats-card fade-in delay-3">
            <img src="https://media.tenor.com/MocFtHG0i3MAAAAi/kawaii-kitty-cat.gif" class="cute-gif">
            <div class="stats-number">{{ $totalPublishers }}</div>
            <div class="stats-label">Penerbit</div>
        </div>
    </div>

</div>

<div class="mt-5 fade-in delay-3">
    <h5 style="color:#cc0077; font-weight:700;">📚 Buku Terbaru</h5>
    <table class="table table-striped shadow">
        <thead>
            <tr>
                <th>Judul</th>
                <th>Kategori</th>
                <th>Penerbit</th>
                <th>Tahun</th>
            </tr>
        </thead>
            <tbody>
    @foreach($latestBooks as $index => $b)
        <tr class="table-row-anim row-delay-{{ $index + 1 }}">
            <td>{{ $b->title }}</td>
            <td>{{ $b->category?->name }}</td>
            <td>{{ $b->publisher?->name }}</td>
            <td>{{ $b->year }}</td>
        </tr>
    @endforeach
</tbody>
    </table>
</div>

@endsection
