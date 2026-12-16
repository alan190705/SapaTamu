@extends('layouts.dashboard')

@section('title', 'Dashboard Super Admin')
@section('subtitle', 'Statistik keseluruhan platform.')

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
    <x-stat-card label="Total Customer" :value="$totalUsers" />
    <x-stat-card label="Total Undangan" :value="$totalInvitations" />
    <x-stat-card label="Undangan Dipublikasikan" :value="$publishedInvitations" />
    <x-stat-card label="Subscription Aktif" :value="$activeSubscriptions" />
    <x-stat-card label="Pembayaran Pending" :value="$pendingPayments" />
    <x-stat-card label="Total Pendapatan" value="Rp {{ number_format($revenue, 0, ',', '.') }}" />
</div>
@endsection