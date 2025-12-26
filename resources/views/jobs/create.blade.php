<x-layout>
  <x-slot:heading>Create Job</x-slot:heading>
  <h1 class="text-4xl font-bold mb-4">Create a New Job Posting</h1>
  <form class="p-8" action="/jobs" method="POST" class="space-y-6">
    @csrf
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
      <input type="text" name="title" id="title" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2" />
    </div>
    <div>
      <label for="location" class="block text-sm font-medium text-gray-700">Location</label>
      <input type="text" name="location" id="location" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2" />
    </div>
    <div>
      <label for="type" class="block text-sm font-medium text-gray-700">Job Type</label>
      <select name="type" id="type" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
        <option value="Full-time">Full-time</option>
        <option value="Part-time">Part-time</option>
        <option value="Contract">Contract</option>
      </select>
    </div>
    <div class="mt-4">
      <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Create Job</button>
    </div>
  </form>
</x-layout>
