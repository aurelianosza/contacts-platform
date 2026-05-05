<x-base-panel :title="$operation === 'create' ? 'Create Contact' : 'Edit Contact'">
    <div class="container-lg">
        <x-card.base-card>
            <x-card.header>
                <a href="{{ route('contacts.index') }}">← Back</a> {{ $operation === 'create' ? 'Create Contact' : 'Edit Contact' }}
            </x-card.header>
        <x-card.body>
            >
                {{ $operation === 'create' ? 'Create Contact' : 'Edit Contact' }}
            </div>
            <div
                class="card-body"
            >
                <form method="POST" action="{{ $operation === 'create' ? route('contacts.store') : route('contacts.update', ['contactId' => $contact->id]) }}">
                    @csrf
                    @if ($operation === 'edit')
                        @method('PUT')
                    @endif
                    <x-inputs.base 
                        label="Name" 
                        name="name" 
                        value="{{ $contact->name ?? '' }}" 
                    />
                    <x-inputs.base 
                        label="Email" 
                        name="email" 
                        type="text" 
                        value="{{ $contact->email ?? '' }}"
                    />
                    <x-inputs.base 
                        label="Phone" 
                        name="contact" 
                        value="{{ $contact->contact ?? '' }}" 
                    />
                    <div class="flex justify-end">
                        <x-buttons.base
                            type="submit"
                            class="bg-blue-500 hover:bg-blue-600 text-white font-semibold py-2 px-4 rounded"
                        >
                            {{ $operation === 'create' ? 'Create' : 'Update' }}
                        </x-buttons.base>

                </form>
            </x-card.body>
        </x-card.base-card>
    </div>
</x-base-panel>
