@extends('admin.layouts.app')

@section('title', 'Рейтинги — Kinotower Admin')
@section('page_title', 'Рейтинги')

@section('breadcrumb')
    <li class="breadcrumb-item active">Рейтинги</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-star mr-1"></i> Список рейтингов
                    </h3>
                    <div class="card-tools">
                        <span class="badge badge-primary">{{ $ratings->count() }} всего</span>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if ($ratings->isEmpty())
                        <div class="text-center text-muted py-5 px-3">
                            <i class="fas fa-star fa-2x mb-2 d-block"></i>
                            <p class="mb-0">Записей пока нет</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th style="width: 70px;">ID</th>
                                        <th>Фильм</th>
                                        <th>Пользователь</th>
                                        <th>Оценка</th>
                                        <th>Создан</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($ratings as $rating)
                                        <tr>
                                            <td>{{ $rating->id }}</td>
                                            <td class="font-weight-bold">{{ $rating->film?->name ?? '—' }}</td>
                                            <td>{{ $rating->user?->fio ?? '—' }}</td>
                                            <td><span class="badge badge-info">{{ $rating->ball }} / 10</span></td>
                                            <td>{{ $rating->created_at?->format('d.m.Y H:i') ?? '—' }}</td>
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
