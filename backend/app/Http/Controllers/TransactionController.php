<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller {
	public function index(Request $request) {
		$transactions = Transaction::where('user_id', $request->user()->id)
			->orderByDesc('date')
			->get();

		return response()->json($transactions);
	}

	public function store(Request $request) {
		$validated = $request->validate([
			'type'        => 'required|in:entrada,saida',
			'description' => 'required|string|max:255',
			'value'       => 'required|numeric|min:0',
			'date'        => 'required|date',
		]);

		$validated['user_id'] = $request->user()->id;

		$transaction = Transaction::create($validated);

		return response()->json($transaction, 201);
	}

	public function update(Request $request, $id) {
		$transaction = Transaction::where('user_id', $request->user()->id)
			->findOrFail($id);

		$validated = $request->validate([
			'type'        => 'sometimes|in:entrada,saida',
			'description' => 'sometimes|string|max:255',
			'value'       => 'sometimes|numeric|min:0',
			'date'        => 'sometimes|date',
		]);

		$transaction->update($validated);

		return response()->json($transaction);
	}

	public function destroy(Request $request, $id) {
		$transaction = Transaction::where('user_id', $request->user()->id)
			->findOrFail($id);

		$transaction->delete();

		return response()->json(['message' => 'Transação removida com sucesso.']);
	}
}
