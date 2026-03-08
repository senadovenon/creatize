<?php

namespace App\Livewire\Admin\Categories;

use App\Models\Category;
use Illuminate\Support\Str;
use Livewire\Component;

class AdminCategories extends Component
{
    public string $typeFilter = '';

    public string $name = '';
    public string $type = '';
    public int $sort_order = 0;

    public ?int $editingId = null;

    public array $typeOptions = [
        'campaign_category' => 'Catégorie campagne',
        'platform' => 'Plateforme',
        'content_type' => 'Type de contenu',
        'advertiser_sector' => 'Secteur annonceur',
        'country_zone' => 'Pays / Zone',
    ];

    public function save(): void
    {
        $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', 'in:campaign_category,platform,content_type,advertiser_sector,country_zone'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        if ($this->editingId) {
            $category = Category::findOrFail($this->editingId);

            $category->update([
                'name' => $this->name,
                'slug' => Str::slug($this->name . '-' . $this->type),
                'type' => $this->type,
                'sort_order' => $this->sort_order,
            ]);

            session()->flash('success', 'Référentiel mis à jour avec succès.');
        } else {
            Category::create([
                'name' => $this->name,
                'slug' => Str::slug($this->name . '-' . $this->type),
                'type' => $this->type,
                'sort_order' => $this->sort_order,
                'is_active' => true,
            ]);

            session()->flash('success', 'Référentiel ajouté avec succès.');
        }

        $this->resetForm();
    }

    public function edit(int $id): void
    {
        $category = Category::findOrFail($id);

        $this->editingId = $category->id;
        $this->name = $category->name;
        $this->type = $category->type;
        $this->sort_order = $category->sort_order;
    }

    public function cancelEdit(): void
    {
        $this->resetForm();
    }

    public function toggleStatus(int $id): void
    {
        $category = Category::findOrFail($id);
        $category->is_active = ! $category->is_active;
        $category->save();
    }

    public function delete(int $id): void
    {
        $category = Category::findOrFail($id);
        $category->delete();

        session()->flash('success', 'Référentiel supprimé avec succès.');
    }

    private function resetForm(): void
    {
        $this->reset(['editingId', 'name', 'type', 'sort_order']);
        $this->sort_order = 0;
    }

    public function render()
    {
        $query = Category::query();

        if ($this->typeFilter !== '') {
            $query->where('type', $this->typeFilter);
        }

        $categories = $query
            ->orderBy('type')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('livewire.admin.categories.admin-categories', [
            'categories' => $categories,
        ])->layout('layouts.admin.app');
    }
}