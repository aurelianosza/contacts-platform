<?php

namespace App\Domain\Exceptions;

class ModelNotFoundException extends BaseDomainException
{
    protected string $model;
    protected int $id;

    public function __construct(string $model, int $id)
    {
        $this->model = $model;
        $this->id = $id;
        parent::__construct("Model '$model' with ID '$id' not found.");
    }

    public function render()
    {
        $exceptionDetails = config('exceptions.models.' . $this->model);

        if (! $exceptionDetails) {
            return response()->view('errors.404', [], 404);
        }

        return redirect()
            ->route($exceptionDetails['index_route'])
            ->with('error', sprintf("Model %s with ID %d not found.", $exceptionDetails['name'], $this->id));
    }
}
