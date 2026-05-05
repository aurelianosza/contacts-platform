<?php

namespace App\Domain\Services;

use App\Domain\Dtos\Contacts\CreateContactDto;
use App\Domain\Dtos\Contacts\UpdateContactDto;
use App\Domain\Exceptions\BaseDomainException;
use App\Models\Contact;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class ContactService {
    
    public function __construct(
        private readonly Contact $contact
    )
    {}

    /**
     * Find many contacts with a query to filter from name, email or phone.
     * 
     * @param string $quqery The query string to filter contacts by name, email or phone.
     * @return \Illuminate\Pagination\LengthAwarePaginator<Contact> A paginated list of Contact models that match the query.
     */
    public function findMany(string $queryString): LengthAwarePaginator
    {
        return $this->contact
            ->where(function($subQuery) use ($queryString) {
                $subQuery->where('name', 'LIKE', "%{$queryString}%")
                    ->orWhere('email', 'LIKE', "%{$queryString}%")
                    ->orWhere('contact', 'LIKE', "%{$queryString}%");
            })
            ->paginate();
    }

    /**
     * Find a single contact by its ID.
     * 
     * @param int $id The ID of the contact to find.
     * @return Contact|null The Contact model with the specified ID, or null if not found
     */
    public function findOne(int $id): ?Contact
    {
        return $this->contact
            ->where('id', $id)
            ->first();
    }

    /**
     * Throws a ModelNotFoundException if the contact is not found.
     * 
     * @param int $id The ID of the contact to find.
     * @return Contact The Contact model with the specified ID.
     * @throws \App\Domain\Exceptions\ModelNotFoundException If the contact is not found.
     */
    public function findOneOrFail(int $id): Contact
    {
        $contact = $this->findOne($id);

        if (! $contact) {
            throw BaseDomainException::modelNotFound(Contact::class, $id);
        }

        return $contact;
    }

    /**
     * Creates a new contact using the provided data.
     * 
     * @param CreateContactDto $contactData The data transfer object containing the information needed to create a new contact.
     * @return Contact The newly created Contact model.
     */
    public function create(CreateContactDto $contactData): Contact
    {
        $contact = new Contact();

        $contact->name = $contactData->name;
        $contact->email = $contactData->email;
        $contact->contact = $contactData->contact;

        $contact->save();

        return $contact;
    }


    /**
     * Saves a model to contact
     * 
     * 
     * @param Contact $contactToSave The contact model to be saved.
     * @return Contact The contact model that was saved.
     */
    public function save(Contact $contactToSave, UpdateContactDto $updateData): Contact
    {
        if (! $contactToSave->exists) {
            throw new \InvalidArgumentException('The contact model must exist before being saved.');
        }

        $contactToSave->name = $updateData->name;
        $contactToSave->email = $updateData->email;
        $contactToSave->contact = $updateData->contact;

        $contactToSave->save();

        return $contactToSave;
    }

    /**
     * Deletes a contact
     * 
     * @param int $contactId The ID of the contact to be deleted.
     * @return void
     */
    public function delete(Contact $contact): void
    {
        if (! $contact->exists) {
            throw new \InvalidArgumentException('The contact model must exist before being deleted.');
        }

        $contact->delete();
    }
}
