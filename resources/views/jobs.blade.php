<x-layout>
  <x-slot:heading>Jobs Page</x-slot:heading>
  <h1 class="text-4xl font-bold mb-4">Jobs Page</h1>
  <ul>
    @foreach ($jobs as $job)
      <li><a href="/jobs/{{ $job['id'] }}"><strong>{{ $job['title'] }} - {{ $job['location'] }} - {{ $job['type'] }}</strong></a></li>
    @endforeach
  </ul>
</x-layout>
