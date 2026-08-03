@php
    $map = [
        // Status proyek
        'in_progress' => ['label' => 'Berjalan', 'class' => 'text-bg-primary'],
        'completed' => ['label' => 'Selesai', 'class' => 'text-bg-success'],
        'cancelled' => ['label' => 'Dibatalkan', 'class' => 'text-bg-secondary'],
        // Status item pekerjaan
        'persiapan' => ['label' => 'Persiapan', 'class' => 'text-bg-secondary'],
        'proses' => ['label' => 'Proses', 'class' => 'text-bg-primary'],
        'selesai' => ['label' => 'Selesai', 'class' => 'text-bg-success'],
        'ditunda' => ['label' => 'Ditunda', 'class' => 'text-bg-warning'],
    ];

    $info = $map[$status] ?? ['label' => ucfirst($status), 'class' => 'text-bg-light'];
@endphp
<span class="badge rounded-pill {{ $info['class'] }}">{{ $info['label'] }}</span>
