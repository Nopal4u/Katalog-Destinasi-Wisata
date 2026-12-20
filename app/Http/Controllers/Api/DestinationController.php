<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDestinationRequest;
use App\Http\Requests\UpdateDestinationRequest;
use App\Http\Resources\DestinationResource;
use App\Models\Destination;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class DestinationController extends Controller
{
    /**
     * Tampilkan daftar destinasi (10 data per halaman).
     */
    public function index(): AnonymousResourceCollection
    {
        $destinations = Destination::latest()->paginate(10);

        return DestinationResource::collection($destinations)->additional([
            'message' => 'Daftar destinasi berhasil diambil',
        ]);
    }

    /**
     * Simpan destinasi baru.
     */
    public function store(StoreDestinationRequest $request): JsonResponse
    {
        $destination = Destination::create($request->validated());

        return (new DestinationResource($destination))
            ->additional(['message' => 'Destinasi berhasil ditambahkan'])
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Tampilkan detail satu destinasi.
     */
    public function show(Destination $destination): DestinationResource
    {
        return (new DestinationResource($destination))
            ->additional(['message' => 'Detail destinasi berhasil diambil']);
    }

    /**
     * Perbarui destinasi (PUT untuk seluruh field, PATCH untuk sebagian field).
     */
    public function update(UpdateDestinationRequest $request, Destination $destination): DestinationResource
    {
        $destination->update($request->validated());

        return (new DestinationResource($destination))
            ->additional(['message' => 'Destinasi berhasil diperbarui']);
    }

    /**
     * Hapus destinasi.
     */
    public function destroy(Destination $destination): Response
    {
        $destination->delete();

        return response()->noContent();
    }
}
