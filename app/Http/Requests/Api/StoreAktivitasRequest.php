<?php

namespace App\Http\Requests\Api;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreAktivitasRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        // Support alias lahan_id
        if (!$this->has('id_lahan') && $this->has('lahan_id')) {
            $this->merge(['id_lahan' => $this->input('lahan_id')]);
        }

        // Support alias siklus_id
        if (!$this->has('id_siklus') && $this->has('siklus_id')) {
            $this->merge(['id_siklus' => $this->input('siklus_id')]);
        }

        // Support alias condition -> kondisi_tanaman
        if (!$this->has('kondisi_tanaman') && $this->has('condition')) {
            $this->merge(['kondisi_tanaman' => $this->input('condition')]);
        }

        // Support alias notes -> catatan
        if (!$this->has('catatan') && $this->has('notes')) {
            $this->merge(['catatan' => $this->input('notes')]);
        }

        // Support alias title -> judul
        if (!$this->has('judul') && $this->has('title')) {
            $this->merge(['judul' => $this->input('title')]);
        }

        // Support alias day_number / dayNumber -> hari_setelah_tanam
        if (!$this->has('hari_setelah_tanam')) {
            if ($this->has('day_number')) {
                $this->merge(['hari_setelah_tanam' => $this->input('day_number')]);
            } elseif ($this->has('dayNumber')) {
                $this->merge(['hari_setelah_tanam' => $this->input('dayNumber')]);
            }
        }
    }

    public function rules(): array
    {
        return [
            'id_lahan' => ['required', 'string', 'exists:lahan,id_lahan'],
            'id_siklus' => ['required', 'string', 'exists:siklus_tanam,id_siklus'],
            'kategori' => ['required', 'string', 'max:50'],
            'judul' => ['nullable', 'string', 'max:150'],
            'kondisi_tanaman' => ['nullable', 'string', 'max:50'],
            'tanggal' => ['required', 'date'],
            'waktu' => ['nullable', 'string', 'max:30'],
            'hari_setelah_tanam' => ['nullable', 'integer', 'min:0'],
            'catatan' => ['nullable', 'string'],
            'id_saprotan' => ['nullable', 'string', 'exists:stok_saprotan,id_saprotan'],
            'jumlah_pakai' => ['nullable', 'numeric', 'min:0.01'],
            'biaya' => ['nullable', 'numeric', 'min:0'],
            'foto_aktivitas' => $this->hasFile('foto_aktivitas')
                ? ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120']
                : ['nullable', 'string', 'max:2000'],
            'foto_aktivitas_list' => ['nullable', 'array', 'max:10'],
            'foto_aktivitas_list.*' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'id_lahan.required' => 'Lahan wajib dipilih.',
            'id_lahan.exists' => 'Lahan yang dipilih tidak valid.',
            'id_siklus.required' => 'Siklus tanam aktif wajib dipilih untuk mencatat aktivitas.',
            'id_siklus.exists' => 'Data siklus tanam tidak valid atau tidak ditemukan.',
            'kategori.required' => 'Kategori aktivitas wajib dipilih.',
            'tanggal.required' => 'Tanggal pelaksanaan aktivitas wajib diisi.',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => 'Validasi data aktivitas gagal. Periksa kembali input Anda.',
            'errors' => $validator->errors(),
        ], 422));
    }
}

