<x-layout>
    <x-slot:heading>REGISTER</x-slot:heading>

    <div class="w-full">
        <form action="/register" method="POST">
            @csrf
            <x-form-field>
                <x-form-label for="first_name">Name</x-form-label>
                <x-form-input
                    id="first_name"
                    name="first_name"
                    required />
            </x-form-field>
            <x-form-errors name="first_name" />

            <x-form-field>
                <x-form-label for="email">Email</x-form-label>
                <x-form-input
                    type="email"
                    id="email"
                    name="email"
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

            <x-form-field>
                <x-form-label for=" password_confirmation"> Password Confirmation</x-form-label>
                <x-form-input
                    type="password"
                    id=" password_confirmation"
                    name=" password_confirmation"
                    required />
            </x-form-field>
            <x-form-errors name=" password_confirmation" />
    </div>
    <div class="flex flex-col-reverse gap-3 border-t border-[#eadfce] pt-6 sm:flex-row sm:justify-end">
        <a href="/" class="inline-flex items-center justify-center rounded-xl border border-[#e8dccd] px-5 py-3 text-sm font-semibold text-[#50473f] transition hover:bg-[#f6f1ea] focus:outline-none focus:ring-4 focus:ring-[#eadfce]">
            <button>Cancel</button>
        </a>

        <x-form-button>Register</x-form-button>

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