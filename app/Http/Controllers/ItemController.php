<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\ShoppingList;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ItemController extends Controller
{
    // Добавляем товар (владелец ИЛИ участник ИЛИ админ)
    public function store(Request $request, ShoppingList $shoppingList)
    {
        $isOwner = $shoppingList->user_id === Auth::id();
        $isMember = $shoppingList->members->contains(Auth::id());
        $isAdmin = Auth::user()->isAdmin();

        if (!$isOwner && !$isMember && !$isAdmin) {
            abort(404);
        }

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'priority' => 'required|string|in:normal,desired,urgent',
        ]);
        
        $shoppingList->items()->create($data);

        return back();
    }

    // Отметить "куплено" (владелец ИЛИ участник ИЛИ админ)
    public function toggle(Item $item)
    {
        $list = $item->shoppingList;
        
        $isOwner = $list->user_id === Auth::id();
        $isMember = $list->members->contains(Auth::id());
        $isAdmin = Auth::user()->isAdmin();

        if (!$isOwner && !$isMember && !$isAdmin) {
            abort(404);
        }

        $item->update(['is_bought' => !$item->is_bought]);
        return back();
    }

    // Удалить (владелец ИЛИ участник ИЛИ админ)
    public function destroy(Item $item)
    {
        $list = $item->shoppingList;
        
        $isOwner = $list->user_id === Auth::id();
        $isMember = $list->members->contains(Auth::id());
        $isAdmin = Auth::user()->isAdmin();

        if (!$isOwner && !$isMember && !$isAdmin) {
            abort(404);
        }
        
        $item->delete();
        return back();
    }
}