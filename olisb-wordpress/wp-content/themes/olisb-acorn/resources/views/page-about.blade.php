@extends('layouts.app')

@section('content')
  <h1 class="text-3xl font-bold mb-6">Lista wpisów</h1>

  @php
    $query = new WP_Query([
      'posts_per_page' => 5, // Liczba wpisów do pobrania
    ]);
  @endphp

  @if ($query->have_posts())
    <ul class="space-y-4">
      @while ($query->have_posts())
        @php $query->the_post(); @endphp
        <li>
          <a href="{{ get_permalink() }}" class="text-xl font-semibold text-blue-600 hover:underline">
            {{ get_the_title() }}
          </a>
          <p class="text-gray-600">{{ get_the_excerpt() }}</p>
        </li>
      @endwhile
    </ul>
    @php wp_reset_postdata(); @endphp
  @else
    <p>Brak wpisów do wyświetlenia.</p>
  @endif
@endsection