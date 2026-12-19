<x-layout>
    <x-slot:heading>Edit Job: {{ $job->title}}</x-slot:heading>

    <div class="w-full">
        <form action="/jobs/{{$job->id}}" method="POST">
            @csrf
            @method("PATCH")
            <div>
                <label for="title" class="mb-2 block text-sm font-semibold text-[#50473f]">Job title</label>
                <input
                    type="text"
                    id="title"
                    name="title"
                    placeholder="e.g. Frontend Developer"
                    required
                    value="{{$job->title}}"
                    class="block w-full rounded-xl border border-[#e8dccd] bg-white px-4 py-3 text-[#1f1b18] shadow-sm outline-none transition placeholder:text-[#a89a8d] focus:border-[#7a6b5e] focus:ring-4 focus:ring-[#eadfce]">
            </div>
            @error('title')
            <p class="text-xs text-red-500 mt-1">{{ $message}}</p>
            @enderror
            <div>
                <label for="salary" class="mb-2 block text-sm font-semibold text-[#50473f]">Salary</label>


                <input
                    type="text"
                    name="salary"
                    id="salary"
                    value="{{$job->salary }}"
                    class="block w-full rounded-xl border border-[#e8dccd] bg-white py-3 pl-8 pr-4 text-[#1f1b18] shadow-sm outline-none transition placeholder:text-[#a89a8d] focus:border-[#7a6b5e] focus:ring-4 focus:ring-[#eadfce]">
                @error('salary')
                <p class="text-xs text-red-500">{{$message}} </p>
                @enderror
            </div>
            <div class="flex flex-col-reverse gap-3 border-t border-[#eadfce] pt-6 sm:flex-row sm:justify-between">
                <div class="flex items-center gap-x-6">
                    <button class=" text-red-500 text-sm font-bold" form="delete-form">Delete</button>
                </div>
                <div class="flex items-center gap-x-6">
                    <a href="/jobs" class="inline-flex items-center justify-center rounded-xl border border-[#e8dccd] px-5 py-3 text-sm font-semibold text-[#50473f] transition hover:bg-[#f6f1ea] focus:outline-none focus:ring-4 focus:ring-[#eadfce]">
                        Cancel
                    </a>
                    <div>
                        <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-[#1f1b18] px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#50473f] focus:outline-none focus:ring-4 focus:ring-[#eadfce]">
                            Update job
                        </button>
                    </div>
                </div>
            </div>

        </form>
        <form method="POST" id="delete-form" action="/jobs/{{$job->id}}" class="hidden">
            @csrf
            @method('DELETE')


        </form>
    </div>
</x-layout>