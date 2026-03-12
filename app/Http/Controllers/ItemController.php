<?php

namespace App\Http\Controllers;

use App\Item;
use App\Category;
use Illuminate\Http\Request;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ItemController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Item::class);
    }

    /**
     * Lista los platillos del restaurante actual.
     */
    public function index()
    {
        // $restaurantId = auth()->user()->restaurants->first()->id;
        $restaurantId = session('active_restaurant_id');
        $items = Item::where('restaurant_id', $restaurantId)
            ->with('category')
            ->orderBy('category_id')
            ->get();

        return view('items.index', compact('items'));
    }

    /**
     * Formulario de creación (solo carga categorías del dueño).
     */
    public function create()
    {
        $user = auth()->user();

        // $restaurantId = $user->restaurants->first()->id;
        $restaurantId = session('active_restaurant_id');
        // dd($restaurantId);
        // Candado del Plan Free: Máximo 15 platillos
        if (! $user->subscribed('premium') && Item::where('restaurant_id', $restaurantId)->count() >= 15) {
            return redirect()->route('item.index')
                ->withStatus(__('Has alcanzado el límite de 15 platillos de tu plan gratuito. ¡Mejora a Premium para crear más!'));
        }

        $categories = Category::where('restaurant_id', $restaurantId)->get();

        return view('items.create', compact('categories'));
    }

    /**
     * Guarda el platillo y optimiza la imagen a WebP.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'price' => 'required|numeric',
            'category_id' => 'required|exists:categories,id',
            'picture' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'picture.max' => 'La imagen no puede superar 2MB.',
            'picture.mimes' => 'Solo se permiten imágenes JPG, PNG o WebP.',
            'picture.image' => 'El archivo debe ser una imagen.',
        ]);
        // Verificar si PHP rechazó el archivo por tamaño
        if ($request->hasFile('picture') === false && $request->has('picture')) {
            return redirect()->back()
                ->withInput()
                ->with('warning', __('La imagen es demasiado pesada. El máximo permitido es 2MB.'));
        }

        $user = auth()->user();
        // $restaurant = $user->restaurants->first();
        $restaurantId = session('active_restaurant_id');

        // Candado del Plan Free: Máximo 15 platillos en total
        if (! $user->subscribed('premium') && Item::where('restaurant_id', $restaurantId)->count() >= 15) {
            return redirect()->route('item.index')
                ->with('warning', __('Has alcanzado el límite de 15 platillos de tu plan gratuito. ¡Mejora a Premium para crear más!'));
        }
        try {


            $item = new Item($request->all());
            $item->restaurant_id = $restaurantId;

            // Manejo manual de booleanos (checkboxes)
            $item->is_available = $request->has('is_available');
            $item->is_featured = $request->has('is_featured');

            if ($request->hasFile('picture')) {
                $item->picture = $this->uploadImage($request->file('picture'));
            }

            $item->save();

            return redirect()->route('item.index')->withStatus(__('Platillo creado exitosamente.'));
        } catch (\Exception $e) {
            \Log::channel('sistema')->error('Error al crear platillo: ' . $e->getMessage());
            return redirect()->back()
                ->withInput()
                ->with('warning', __('Ocurrió un error al guardar el platillo. Por favor intenta de nuevo.'));
        }
    }

    public function edit(Item $item)
    {
        $restaurantId = session('active_restaurant_id');
        $categories = Category::where('restaurant_id', $restaurantId)->get();

        return view('items.edit', compact('item', 'categories'));
    }

    public function update(Request $request, Item $item)
    {

        $restaurantId = session('active_restaurant_id');

        // 1. SEGURIDAD: Validar que el platillo sea del usuario
        if ($item->restaurant_id !== $restaurantId) {
            abort(403);
        }
        // 1. Validaciones estrictas (Recuperamos la de la foto)
        $request->validate([
            'name' => 'required|max:255',
            'price' => 'required|numeric',
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->where(function ($query) use ($restaurantId) {
                    $query->where('restaurant_id', $restaurantId);
                }),
            ],
            'picture' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048', // <--- ¡Regresó!
        ], [
            'picture.max' => 'La imagen no puede superar 2MB.',
            'picture.mimes' => 'Solo se permiten imágenes JPG, PNG o WebP.',
            'picture.image' => 'El archivo debe ser una imagen.',
        ]);
        // Verificar si PHP rechazó el archivo por tamaño
        if ($request->hasFile('picture') === false && $request->has('picture')) {
            return redirect()->back()
                ->withInput()
                ->with('warning', __('La imagen es demasiado pesada. El máximo permitido es 2MB.'));
        }

        try {
            $item->fill($request->all());

            $item->is_available = $request->has('is_available');
            $item->is_featured = $request->has('is_featured');

            if ($request->hasFile('picture')) {
                if ($item->picture) {
                    \Storage::disk('public')->delete($item->picture);
                }
                $item->picture = $this->uploadImage($request->file('picture'));
            }

            $item->save();

            return redirect()->route('item.index')
                ->withStatus(__('El platillo "' . $item->name . '" se actualizó correctamente.'));
        } catch (\Exception $e) {
            \Log::channel('sistema')->error('Error al actualizar platillo: ' . $e->getMessage());
            return redirect()->back()
                ->withInput()
                ->with('warning', __('Ocurrió un error al actualizar el platillo. Por favor intenta de nuevo.'));
        }
    }

    public function destroy(Item $item)
    {
        if ($item->picture) {
            Storage::disk('public')->delete($item->picture);
        }

        $item->delete();

        return redirect()->route('item.index')->withStatus(__('Platillo eliminado del menú.'));
    }

    /**
     * Función privada para no repetir lógica de imagen.
     */
    private function uploadImage($file)
    {
        $filename = time() . '.webp';
        $path = 'items/' . $filename;

        $img = Image::make($file->getRealPath())
            ->resize(600, null, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            })
            ->encode('webp', 80);

        Storage::disk('public')->put($path, $img);

        return $path;
    }
}
