@extends('layouts.app')

@section('title', 'Jadwal Latihan - UKM Taekwondo ITPLN')

@section('content')

<section class="schedule-section">

    <div class="container">

        <div class="programs-header text-center">

            <span class="section-subtitle">
                JADWAL
            </span>

            <h1>
                Jadwal Latihan
            </h1>

            <p>
                Jadwal latihan aktif
                UKM Taekwondo Institut Teknologi PLN.
            </p>

        </div>


        <div class="schedule-list-wrapper">

            @forelse ($schedules as $schedule)

                <div class="schedule-card">

                    <div class="schedule-day-col">

                        <span>

                            @switch($schedule->day_of_week)

                                @case(1)
                                    SENIN
                                    @break

                                @case(2)
                                    SELASA
                                    @break

                                @case(3)
                                    RABU
                                    @break

                                @case(4)
                                    KAMIS
                                    @break

                                @case(5)
                                    JUMAT
                                    @break

                                @case(6)
                                    SABTU
                                    @break

                                @case(7)
                                    MINGGU
                                    @break

                            @endswitch

                        </span>

                    </div>


                    <div class="schedule-info-col">

                        <h2 class="schedule-title">
                            Latihan Taekwondo
                        </h2>

                        <p class="schedule-time">

                            {{ substr(
                                $schedule->time_start,
                                0,
                                5
                            ) }}

                            —

                            {{ substr(
                                $schedule->time_end,
                                0,
                                5
                            ) }}

                            WIB

                        </p>


                        @if ($schedule->location)

                            <p>
                                <strong>Lokasi:</strong>
                                {{ $schedule->location }}
                            </p>

                        @endif


                        @if ($schedule->notes)

                            <p>
                                {{ $schedule->notes }}
                            </p>

                        @endif

                    </div>

                </div>

            @empty

                <p>
                    Jadwal latihan belum tersedia.
                </p>

            @endforelse

        </div>

    </div>

</section>

@endsection