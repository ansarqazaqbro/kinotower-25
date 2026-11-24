@extends('admin.layouts.app')

@section('title', 'Фильмы — Kinotower Admin')
@section('page_title', 'Фильмы')

@section('breadcrumb')
    <li class="breadcrumb-item active">Фильмы</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-film mr-1"></i> Список фильмов
                    </h3>
                    <div class="card-tools">
                        <span class="badge badge-primary">{{ $films->count() }} всего</span>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if ($films->isEmpty())
                        <div class="text-center text-muted py-5 px-3">
                            <i class="fas fa-film fa-2x mb-2 d-block"></i>
                            <p class="mb-0">Записей пока нет</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th style="width: 60px;">ID</th>
                                        <th style="width: 72px;">Постер</th>
                                        <th>Название</th>
                                        <th>Жанры</th>
                                        <th>Страна</th>
                                        <th>Год</th>
                                        <th>Длительность</th>
                                        <th>Возраст</th>
                                        <th>Рейтинг</th>
                                        <th>Отзывы</th>
                                        <th>Ссылки</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($films as $film)
                                        <tr>
                                            <td class="align-middle">{{ $film->id }}</td>
                                            <td class="align-middle text-center">
                                                @if ($film->link_img)
                                                    <img src="{{ $film->link_img }}" alt="{{ $film->name }}" width="50" class="rounded shadow-sm">
                                                @else
                                                    <span class="text-muted">—</span>
                                                @endif
                                            </td>
                                            <td class="align-middle font-weight-bold">{{ $film->name }}</td>
                                            <td class="align-middle">
                                                @if ($film->categories->isEmpty())
                                                    <span class="text-muted">—</span>
                                                @else
                                                    @foreach ($film->categories as $category)
                                                        <span class="badge badge-info mr-1 mb-1">{{ $category->name }}</span>
                                                    @endforeach
                                                @endif
                                            </td>
                                            <td class="align-middle">{{ $film->country?->name ?? '—' }}</td>
                                            <td class="align-middle">{{ $film->year_of_issue }}</td>
                                            <td class="align-middle text-nowrap">{{ $film->duration }} мин.</td>
                                            <td class="align-middle"><span class="badge badge-secondary">{{ $film->age }}+</span></td>
                                            <td class="align-middle text-nowrap">
                                                @if ($film->ratings_avg_ball !== null)
                                                    <span class="badge badge-warning">
                                                        <i class="fas fa-star mr-1"></i>{{ number_format((float) $film->ratings_avg_ball, 1) }}
                                                    </span>
                                                    <small class="text-muted ml-1">({{ $film->ratings_count }})</small>
                                                @else
                                                    <span class="text-muted">—</span>
                                                @endif
                                            </td>
                                            <td class="align-middle text-center">
                                                <span class="badge badge-primary">{{ $film->reviews_count }}</span>
                                            </td>
                                            <td class="align-middle text-nowrap">
                                                <div class="d-flex flex-column" style="gap: 0.25rem;">
                                                    @if ($film->link_kinopoisk)
                                                        <a href="{{ $film->link_kinopoisk }}" target="_blank" rel="noopener noreferrer" class="btn btn-xs btn-outline-warning text-dark">
                                                            <i class="fas fa-external-link-alt mr-1"></i>Кинопоиск
                                                        </a>
                                                    @endif
                                                    @if ($film->link_video)
                                                        <a href="{{ $film->link_video }}" target="_blank" rel="noopener noreferrer" class="btn btn-xs btn-outline-danger">
                                                            <i class="fas fa-play-circle mr-1"></i>Трейлер
                                                        </a>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
