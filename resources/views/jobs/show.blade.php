<x-layout>
  <x-slot:heading>Job Details</x-slot:heading>
  <h1 class="text-4xl font-bold mb-4">{{ $job['title'] }}</h1>
  <p class="text-lg mb-2">Location: {{ $job['location'] }}</p>
  <p class="text-lg mb-2">Type: {{ $job['type'] }}</p>
  <x-button href="/jobs/{{ $job['id'] }}/edit">Edit</x-button>
</x-layout>
