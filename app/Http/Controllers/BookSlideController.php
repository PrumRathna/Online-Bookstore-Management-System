<?php

namespace App\Http\Controllers;

use App\Models\BookSlide;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class BookSlideController extends Controller
{
    public function index()
    {
        $slides = BookSlide::orderBy('sort_order')->orderBy('id')->get();

        return view('dashboard.slides', compact('slides'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'subtitle' => ['nullable', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'button_label' => ['nullable', 'string', 'max:100'],
            'button_url' => ['nullable', 'string', 'max:2048', $this->buttonUrlRule()],
            'sort_order' => ['required', 'integer', 'min:0'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $imagePath = $this->storeImage($request);

        try {
            BookSlide::create([
                ...collect($validated)->except('image')->all(),
                'image_path' => $imagePath,
            ]);
        } catch (\Throwable $exception) {
            File::delete(public_path($imagePath));
            throw $exception;
        }

        return redirect()->route('slides.index')->with('success', 'Slideshow slide added.');
    }

    public function update(Request $request, BookSlide $slide)
    {
        $validated = $request->validateWithBag('editSlide', [
            'subtitle' => ['nullable', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'button_label' => ['nullable', 'string', 'max:100'],
            'button_url' => ['nullable', 'string', 'max:2048', $this->buttonUrlRule()],
            'sort_order' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $oldImagePath = $slide->image_path;
        $newImagePath = $request->hasFile('image') ? $this->storeImage($request) : null;

        try {
            $slide->update([
                ...collect($validated)->except('image')->all(),
                ...($newImagePath ? ['image_path' => $newImagePath] : []),
            ]);
        } catch (\Throwable $exception) {
            if ($newImagePath) {
                File::delete(public_path($newImagePath));
            }

            throw $exception;
        }

        if ($newImagePath) {
            $this->deleteManagedImage($oldImagePath);
        }

        return redirect()->route('slides.index')->with('success', 'Slideshow slide updated.');
    }

    public function destroy(BookSlide $slide)
    {
        $imagePath = $slide->image_path;
        $slide->delete();
        $this->deleteManagedImage($imagePath);

        return redirect()->route('slides.index')->with('success', 'Slideshow slide deleted.');
    }

    private function storeImage(Request $request): string
    {
        $directory = public_path('assets/slides');
        File::ensureDirectoryExists($directory);

        $file = $request->file('image');
        $filename = Str::uuid() . '.' . $file->extension();
        $file->move($directory, $filename);

        return 'assets/slides/' . $filename;
    }

    private function deleteManagedImage(string $path): void
    {
        if (Str::startsWith($path, 'assets/slides/')) {
            File::delete(public_path('assets/slides/' . basename($path)));
        }
    }

    private function buttonUrlRule(): \Closure
    {
        return function (string $attribute, mixed $value, \Closure $fail): void {
            if ($value === null || $value === '') {
                return;
            }

            if (str_starts_with($value, '/') && !str_starts_with($value, '//')) {
                return;
            }

            $url = parse_url($value);
            if (
                filter_var($value, FILTER_VALIDATE_URL) === false
                || !in_array($url['scheme'] ?? null, ['http', 'https'], true)
                || empty($url['host'])
            ) {
                $fail('The button link must be a site path or an HTTP(S) URL.');
            }
        };
    }
}
