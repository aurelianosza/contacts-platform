<x-base-panel
    title="Delete Contact"
>
    <div class="container-lg">
        <x-card.base-card>
            <x-card.header>
                <a href="{{ route('contacts.index') }}">← Back</a> Delete contact
            </x-card.header>
            <x-card.body>
                <h5 class="card-title">{{ $contact->name }}</h5>
                <p class="card-text">
                    <strong>Email:</strong> {{ $contact->email }}<br>
                    <strong>Phone:</strong> {{ $contact->contact }}<br>
                </p>
                
                <div class="alert alert-warning" role="alert">
                    <strong>Warning:</strong> Are you sure you want to delete this contact?
                </div>

                <form method="POST" action="{{ route('contacts.destroy', $contact) }}">
                    @csrf
                    @method('DELETE')
                    
                    <div class="d-flex gap-2">
                        <x-buttons.base type="submit" class="btn btn-danger">Delete Contact</x-buttons.base>
                        <a href="{{ route('contacts.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </x-card.body>
        </x-card.base-card>
    </div>
</x-base-panel>
