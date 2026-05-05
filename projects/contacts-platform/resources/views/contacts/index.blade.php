<x-base-panel title="Contacts">
    <div class="container-lg">
        <div
            class="d-flex justify-content-end my-3"
        >
            <a href="{{ route('contacts.create') }}" class="btn btn-primary">Create Contact</a>
        </div>
        <x-card.base-card>
            <x-card.header>
                Contacts List
            </x-card.header>
            <x-card.body>
                <div
                    class="d-flex flex-column my-3"
                >
                    <form method="GET" action="{{ route('contacts.index') }}">
                        @csrf
                        <x-inputs.base
                            autofocus
                            label="Search"
                            type="text"
                            name="query"
                            placeholder="Search contacts..."
                            class="me-2"
                            value="{{ request('query') }}"
                        />
                    </form>
                </div>
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($contacts as $contact)
                            <tr>
                                <td>{{ $contact->id }}</td>
                                <td>{{ $contact->name }}</td>
                                <td>{{ $contact->email }}</td>
                                <td>{{ $contact->contact }}</td>
                                <td>
                                    <a href="{{ route('contacts.show', $contact) }}" class="btn btn-sm btn-info">View</a>
                                    <a href="{{ route('contacts.edit', $contact) }}" class="btn btn-sm btn-primary">Edit</a>
                                    <a href="{{ route('contacts.delete', $contact) }}" class="btn btn-sm btn-danger">Delete</a>
                                </td>
                            </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">No contacts found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                        
                    </table>
                    <div class="d-flex justify-content-end">
                        {{ $contacts->links() }}
                    </div>
                </div>
            </x-card.body>
        </x-card.base-card>
    </div>
</x-base-panel>
