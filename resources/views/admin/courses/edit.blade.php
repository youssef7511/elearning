<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="kicker">Admin CRUD</p>
                <h2 class="mt-2 text-4xl font-extrabold tracking-tight text-slate-950">Edit course</h2>
            </div>
            <a href="{{ route('admin.courses.index') }}" class="btn-ghost">Back to courses</a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto grid max-w-6xl gap-6 px-4 sm:px-6 lg:grid-cols-[0.72fr_0.28fr] lg:px-8">
            <div class="panel border-amber-200 bg-gradient-to-br from-white to-amber-50">
                <form method="POST" action="{{ route('admin.courses.update', $course) }}" class="space-y-6">
                    @csrf
                    @method('PUT')
                    @include('admin.courses.partials.form', ['course' => $course, 'submitLabel' => 'Save changes'])
                </form>
            </div>

            <aside class="panel space-y-4">
                <p class="kicker">Live record</p>
                <div class="space-y-3 text-sm leading-7 text-slate-600">
                    <p>Any change here updates the public course detail page immediately.</p>
                    <p>Use the course list to see whether payments or enrollments already exist.</p>
                    <p>If the course has active references, deletion is blocked for safety.</p>
                </div>
            </aside>
        </div>
    </div>
</x-app-layout>
