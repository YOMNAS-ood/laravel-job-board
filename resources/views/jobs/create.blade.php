<x-layout>
    <x-slot:heading>Create New Job</x-slot:heading>

    <div class="w-full">
        <p class="mb-8 text-sm leading-6 text-gray-600">We just need some information </p>
        <form action="/jobs" method="POST">
            @csrf
            <x-form-field>

                <x-form-input
                    id="title"
                    name="title"
                    required
                    placeholder="e.g. Frontend Developer" />
            </x-form-field>
            <x-form-errors name="titel" />

            <x-form-field>
                <x-form-label for="salary"> Job Salary</x-form-label>
                <x-form-input
                    id="salary"
                    name="salary"
                    required
                    placeholder="e.g. Frontend Developer" />
            </x-form-field>
            <x-form-errors name="salary" />

    </div>
    <div class="flex flex-col-reverse gap-3 border-t border-[#eadfce] pt-6 sm:flex-row sm:justify-end">
        <a href="/jobs" class="inline-flex items-center justify-center rounded-xl border border-[#e8dccd] px-5 py-3 text-sm font-semibold text-[#50473f] transition hover:bg-[#f6f1ea] focus:outline-none focus:ring-4 focus:ring-[#eadfce]">
            Cancel
        </a>
        <x-form-button>Create </x-form-button>

        <!-- <div class="mt-5">
                                @if($errors->any())
                                <ul>
                                    @foreach($errors->all() as $error)
                                    <li class="text-red-500 ">
                                        {{$error}}
                                    </li>
                                    @endforeach
                                </ul>
                                @endif
                            </div> -->
    </div>

    </form>
    </div>
</x-layout>