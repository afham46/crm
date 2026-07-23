
@extends('layouts.main')




@foreach ($orders as $order)
@if (Auth::user()->name === $order->order_assign)

    <div class="media d-flex mb-3 ms-3">
    <span class="avatar flex-shrink-0">
    <img alt src="assets/img/profiles/avatar-02.jpg">
    </span>
    <div class="media-body flex-grow-1">
    <p class="noti-details"><span class="noti-title">{{ $order->order_assign }}</span> New order has been assigned to you </p>
    <p class="noti-time"><span class="notification-time">{{ $order->created_at }}</span></p>
    </div>
    </div>


@endif
@endforeach


