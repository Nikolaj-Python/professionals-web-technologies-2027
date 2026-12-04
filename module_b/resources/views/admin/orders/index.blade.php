@extends('admin.layout')

@section('title', 'Заказы')

@section('content')
<h1 class="h3 mb-4">Заказы</h1>

<div class="card">
    <table class="table table-hover mb-0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Клиент</th>
                <th>Рецепт</th>
                <th>Сумма</th>
                <th>Статус</th>
                <th>Дата</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
            <tr>
                <td>{{ $order->id }}</td>
                <td>{{ $order->user?->email }}</td>
                <td>{{ $order->recipe?->title }}</td>
                <td>{{ $order->total_amount }} ₽</td>
                <td>
                    @php
                        $badges = [
                            'pending' => 'warning',
                            'paid' => 'success',
                            'failed' => 'danger',
                            'expired' => 'secondary',
                        ];
                    @endphp
                    <span class="badge bg-{{ $badges[$order->status] ?? 'secondary' }}">{{ $order->status }}</span>
                </td>
                <td>{{ $order->created_at->format('d.m.Y H:i') }}</td>
                <td>
                    @if(in_array($order->status, ['failed', 'expired']))
                    <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" class="d-inline" onsubmit="return confirm('Удалить заказ?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">Удалить</button>
                    </form>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="text-center text-muted py-4">Заказов пока нет</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3">{{ $orders->links() }}</div>
@endsection
