<x-base-panel title="Contact Details">
    <div class="container-lg">
        <x-card.base-card>
            <x-card.header>
                <a href="{{ route('contacts.index') }}">← Back</a> Contact details
            </x-card.header>
            <x-card.body>
                <p><strong>Name:</strong> {{ $contact->name }}</p>
                <p><strong>Email:</strong> {{ $contact->email }}</p>
                <p><strong>Phone:</strong> {{ $contact->contact }}</p>
                <a href="{{ route('contacts.edit', $contact) }}" class="btn btn-primary">Edit</a>
                <a href="{{ route('contacts.delete', $contact) }}" class="btn btn-danger">Delete</a>
            </x-card.body>
        </x-card.base-card>
    </div>
</x-base-panel>
