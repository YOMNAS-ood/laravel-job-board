<x-layout>
    <x-slot:heading>Job</x-slot:heading>
    <h2>{{ $job->title}}</h2>
    <p>
        this jop pays{{ $job->salary }} per year!!
    </p>
    @can('edit', $job)
    <p>
        <x-button href="/jobs/{{$job->id}}/edit"> Edit Job </x-button>
    </p>
    @endcan
</x-layout>