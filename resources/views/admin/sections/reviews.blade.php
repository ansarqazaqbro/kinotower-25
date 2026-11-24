@extends('admin.layouts.app')

@section('title', 'Отзывы — Kinotower Admin')
@section('page_title', 'Отзывы')

@section('breadcrumb')
    <li class="breadcrumb-item active">Отзывы</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-comments mr-1"></i> Список отзывов
                    </h3>
                    <div class="card-tools">
                        <span class="badge badge-primary">{{ $reviews->count() }} всего</span>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if ($reviews->isEmpty())
                        <div class="text-center text-muted py-5 px-3">
                            <i class="fas fa-comments fa-2x mb-2 d-block"></i>
                            <p class="mb-0">Записей пока нет</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th style="width: 70px;">ID</th>
                                        <th>Фильм</th>
                                        <th>Автор</th>
                                        <th>Текст отзыва</th>
                                        <th>Статус</th>
                                        <th>Создан</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($reviews as $review)
                                        <tr>
                                            <td>{{ $review->id }}</td>
                                            <td class="font-weight-bold">{{ $review->film?->name ?? '—' }}</td>
                                            <td>{{ $review->user?->fio ?? '—' }}</td>
                                            <td>{{ $review->message }}</td>
                                            <td>
                                                @if ($review->is_approved)
                                                    <span class="badge badge-success">Одобрен</span>
                                                @else
                                                    <span class="badge badge-warning">На модерации</span>
                                                @endif
                                            </td>
                                            <td>{{ $review->created_at?->format('d.m.Y H:i') ?? '—' }}</td>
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
