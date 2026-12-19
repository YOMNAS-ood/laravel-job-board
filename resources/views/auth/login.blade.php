<x-layout>
    <x-slot:heading>LOG IN</x-slot:heading>

    <div class="w-full">
        <form action="/login" method="POST">
            @csrf

            <x-form-field>
                <x-form-label for="email">EMAIL</x-form-label>
                <x-form-input
                    type="email"
                    id="email"
                    name="email"
                    :value="old('email')"
                    required />
            </x-form-field>
            <x-form-errors name="email" />

            <x-form-field>
                <x-form-label for="password">PASSWORD</x-form-label>
                <x-form-input
                    type="password"
                    id="password"
                    name="password"
                    required />
            </x-form-field>
            <x-form-errors name="password" />

            <div class="mt-6 flex flex-col-reverse gap-3 border-t border-[#eadfce] pt-6 sm:flex-row sm:justify-end">
                <a href="/" class="inline-flex items-center justify-center rounded-xl border border-[#e8dccd] px-5 py-3 text-sm font-semibold text-[#50473f] transition hover:bg-[#f6f1ea] focus:outline-none focus:ring-4 focus:ring-[#eadfce]">
                    Cancel
                </a>
                <x-form-button>Log in</x-form-button>
            </div>
        </form>
    </div>
</x-layout>