<x-layout>
  <x-slot:heading>Edit Job</x-slot:heading>
  <h1 class="text-4xl font-bold mb-4">Edit a Job Posting</h1>
  <form class="p-8" action="/jobs/{{ $job->id }}" method="POST" class="space-y-6">
    @csrf
    @method('PATCH')
    @if ($errors->any())
      <div class="mb-4">
        <ul class="list-disc list-inside text-red-600">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif
    <div>
      <label for="title" class="block text-sm font-medium text-gray-700">Job Title</label>
      <input value="{{ $job->title }}" type="text" name="title" id="title" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2" />
    </div>
    <div>
      <label for="location" class="block text-sm font-medium text-gray-700">Location</label>
      <input value="{{ $job->location }}" type="text" name="location" id="location" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2" />
    </div>
    <div>
      <label for="type" class="block text-sm font-medium text-gray-700">Job Type</label>
      <select value="{{ $job->type }}" name="type" id="type" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
        <option value="Full-time">Full-time</option>
        <option value="Part-time">Part-time</option>
        <option value="Contract">Contract</option>
      </select>
    </div>
    <div class="mt-4">
      <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Update</button>
    </div>
  </form>
  <form class="p-8" action="/jobs/{{ $job->id }}" method="POST" class="space-y-6">
    @csrf
    @method('DELETE')
    <div class="mt-4">
      <x-button href="/jobs/{{ $job->id }}/">Delete</x-button>

    </div>
  </form>
</x-layout>
