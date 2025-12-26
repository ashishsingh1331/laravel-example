<x-layout>
  <x-slot:heading>Jobs Page</x-slot:heading>
  <h1 class="text-4xl  font-bold mb-4">Jobs Page</h1>
  <ul class="space-y-4">
    @foreach ($jobs as $job)
      <li>
        <div>{{ $job->employer->name }}</div>
        <a class="block px-4 py-6 border border-gray-200" href="/jobs/{{ $job['id'] }}">
          <strong>{{ $job['title'] }} - {{ $job['location'] }} - {{ $job['type'] }}
            </strong>
          </a>
        </li>
    @endforeach
  </ul>
  <div class="mt-6">
    {{ $jobs->links() }}
  </div>
</x-layout>
