
@extends('layouts.app')

@section('title', 'Capstone | منصة إدارة مشاريع التخرج')

@section('content')

<main class="hero">

    <section class="hero-content">

        <!-- العنوان التعريفي -->
        <div class="eyebrow">
            منصة أكاديمية لإدارة المشاريع
        </div>

        <!-- اسم المنصة -->
        <h1>
            <span>Ca</span>pstone
        </h1>

        <!-- وصف المنصة -->
        <h2>
            منصة لإدارة دورة حياة مشاريع التخرج
        </h2>

        <!-- زر الدخول للمنصة -->
        <div class="hero-buttons">

            <a href="{{ route('ui.login') }}"
               class="start-btn">

                الدخول للمنصة

                <span aria-hidden="true">←</span>

            </a>

        </div>

    </section>

</main>

@endsection
