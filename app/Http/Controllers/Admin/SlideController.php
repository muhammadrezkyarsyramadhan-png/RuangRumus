<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSlideRequest;
use App\Http\Requests\UpdateSlideRequest;
use App\Models\Slide;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class SlideController extends Controller
{
    private function dataFromRequest(StoreSlideRequest|UpdateSlideRequest $request): array
    {
        $data = $request->safe()->except([
            'redirect_to',
            'steps_text',
            'formula_image',
            'illustration_image',
            'remove_formula_image',
            'remove_illustration_image',
        ]);
        $data['steps'] = collect(preg_split('/\r\n|\r|\n/', (string) $request->input('steps_text')))
            ->map(fn ($s) => trim($s))
            ->filter()
            ->values()
            ->all();

        return $data;
    }

    private function storeImage(UploadedFile $file, string $directory): string
    {
        $path = $file->store($directory, 'public');

        if ($path === false) {
            throw new RuntimeException('Gambar tidak dapat disimpan. Silakan coba lagi.');
        }

        return $path;
    }

    private function deleteOldImages(array $paths): void
    {
        foreach (array_filter($paths) as $path) {
            if (! Storage::disk('public')->delete($path)) {
                Log::warning('Gambar slide lama tidak dapat dihapus.', ['path' => $path]);
            }
        }
    }

    public function store(StoreSlideRequest $request)
    {
        $data = $this->dataFromRequest($request);
        $data['formula_image_url'] = $request->file('formula_image')
            ? $this->storeImage($request->file('formula_image'), 'slides/formulas')
            : null;
        $data['illustration_image_url'] = $request->file('illustration_image')
            ? $this->storeImage($request->file('illustration_image'), 'slides/illustrations')
            : null;

        Slide::create($data);

        return $this->redirectAfterSave($request->input('redirect_to'), 'Slide berhasil ditambahkan.');
    }

    public function update(UpdateSlideRequest $request, Slide $slide)
    {
        $data = $this->dataFromRequest($request);
        $oldImagePaths = [];

        foreach ([
            'formula_image' => ['url' => 'formula_image_url', 'directory' => 'slides/formulas'],
            'illustration_image' => ['url' => 'illustration_image_url', 'directory' => 'slides/illustrations'],
        ] as $field => $image) {
            if ($request->file($field)) {
                if ($slide->{$image['url']}) {
                    $oldImagePaths[] = $slide->{$image['url']};
                }

                $data[$image['url']] = $this->storeImage($request->file($field), $image['directory']);
            } elseif ($request->boolean('remove_'.$field)) {
                if ($slide->{$image['url']}) {
                    $oldImagePaths[] = $slide->{$image['url']};
                }

                $data[$image['url']] = null;
                $data[str_replace('_url', '_caption', $image['url'])] = null;
            }
        }

        $slide->update($data);
        $this->deleteOldImages($oldImagePaths);

        return $this->redirectAfterSave($request->input('redirect_to'), 'Slide berhasil diperbarui.');
    }

    private function redirectAfterSave(?string $target, string $message): RedirectResponse
    {
        $subtopicsUrl = route('admin.subtopics.index');

        if ($target !== null && str_starts_with($target, $subtopicsUrl)) {
            return redirect($target)->with('success', $message);
        }

        return redirect()
            ->route('admin.subtopics.index')
            ->with('success', $message);
    }

    public function destroy(Slide $slide)
    {
        $this->deleteOldImages([
            $slide->formula_image_url,
            $slide->illustration_image_url,
        ]);
        $slide->delete();

        return back()->with('success', 'Slide dihapus.');
    }
}
