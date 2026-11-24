@extends('admin.layouts.app')

@section('title', 'Пользователи — Kinotower Admin')
@section('page_title', 'Пользователи')

@section('breadcrumb')
    <li class="breadcrumb-item active">Пользователи</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-users mr-1"></i> Список пользователей
                    </h3>
                    <div class="card-tools">
                        <span class="badge badge-primary">{{ $users->count() }} всего</span>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if ($users->isEmpty())
                        <div class="text-center text-muted py-5 px-3">
                            <i class="fas fa-users fa-2x mb-2 d-block"></i>
                            <p class="mb-0">Записей пока нет</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th style="width: 70px;">ID</th>
                                        <th>ФИО</th>
                                        <th>Email</th>
                                        <th>Пол</th>
                                        <th>Дата рождения</th>
                                        <th>Отзывов</th>
                                        <th>Оценок</th>
                                        <th>Создан</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($users as $user)
                                        <tr>
                                            <td>{{ $user->id }}</td>
                                            <td class="font-weight-bold">{{ $user->fio }}</td>
                                            <td>{{ $user->email }}</td>
                                            <td>{{ $user->gender?->name ?? '—' }}</td>
                                            <td>{{ $user->birthday?->format('d.m.Y') ?? '—' }}</td>
                                            <td><span class="badge badge-info">{{ $user->reviews_count }}</span></td>
                                            <td><span class="badge badge-secondary">{{ $user->ratings_count }}</span></td>
                                            <td>{{ $user->created_at?->format('d.m.Y H:i') ?? '—' }}</td>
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
