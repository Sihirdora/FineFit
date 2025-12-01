@extends('layouts.app') 

{{-- Asumsi Header/Sidebar sudah ditangani oleh layouts.app --}}

@section('content')
<div class="p-8">
    <div class="max-w-7xl mx-auto">
        @livewire('checkout')
    </div>
</div>
@endsection