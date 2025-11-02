<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Illuminate\Support\Str;

class PostForm extends Component
{
    public $title = '';
    public $slug = '';
    public $content = '';
    
    // Atur agar slug otomatis update saat title berubah
    public function updatedTitle($value)
    {
        $this->slug = Str::slug($value);
    }
    
    // Method untuk menyimpan data
    public function save()
    {
        $this->validate([
            'title' => 'required|min:3',
            'slug' => 'required|unique:posts,slug',
            'content' => 'required',
        ]);
        
        // Simpan ke database
        // Post::create([
        //     'title' => $this->title,
        //     'slug' => $this->slug,
        //     'content' => $this->content,
        // ]);
        
        session()->flash('message', 'Post berhasil disimpan!');
        
        // Reset form
        $this->reset(['title', 'slug', 'content']);
    }
    
    public function render()
    {
        return view('livewire.post-form');
    }
}
