<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-widest text-[#6C8281]">
                    Kampanye &amp; Voucher
                </p>
                <h1 class="text-2xl font-extrabold text-[#2A3E3D] tracking-tight">
                    Kelola Promo &amp; Voucher Diskon
                </h1>
            </div>

            <a href="{{ route('admin.promos.create') }}" class="wh-btn-gold">
                + Tambah Promo Baru
            </a>
        </div>
    </x-slot>

    <div class="space-y-5">

        {{-- Notifikasi --}}
        @if (session('success'))
            <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl text-sm font-semibold">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-2xl text-sm font-semibold">
                {{ session('error') }}
            </div>
        @endif

        {{-- Tabel Promo --}}
        <div class="wh-table-wrap">
            <div class="overflow-x-auto">
                <table class="wh-table">
                    <thead class="wh-thead">
                        <tr>
                            <th class="wh-th">Kode Promo</th>
                            <th class="wh-th">Nama Promo</th>
                            <th class="wh-th">Nilai Diskon</th>
                            <th class="wh-th">Min. Transaksi</th>
                            <th class="wh-th">Kuota</th>
                            <th class="wh-th">Masa Berlaku</th>
                            <th class="wh-th">Status</th>
                            <th class="wh-th text-right">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#EAF1F1]">
                        @forelse ($promos as $promo)
                            <tr class="hover:bg-[#F7FAFA]">

                                <td class="wh-td font-extrabold text-[#D59E34] tracking-wider">
                                    {{ $promo->kode_promo }}
                                </td>

                                <td class="wh-td font-bold text-[#2A3E3D]">
                                    {{ $promo->nama_promo }}
                                </td>

                                <td class="wh-td font-extrabold text-[#3E5857]">
                                    @if ($promo->tipe_diskon === 'persen')
                                        {{ (int) $promo->nilai_diskon }}%
                                    @else
                                        Rp {{ number_format($promo->nilai_diskon, 0, ',', '.') }}
                                    @endif
                                </td>

                                <td class="wh-td text-[#54706F]">
                                    Rp {{ number_format($promo->min_transaksi, 0, ',', '.') }}
                                </td>

                                <td class="wh-td text-[#54706F]">
                                    {{ $promo->kuota !== null ? $promo->kuota . 'x' : 'Tak terbatas' }}
                                </td>

                                <td class="wh-td text-xs text-[#6C8281]">
                                    {{ $promo->mulai_berlaku ? $promo->mulai_berlaku->format('d/m/Y') : 'Sekarang' }}
                                    -
                                    {{ $promo->berakhir_pada ? $promo->berakhir_pada->format('d/m/Y') : 'Seterusnya' }}
                                </td>

                                <td class="wh-td">
                                    <span class="px-3 py-1 text-[10px] rounded-full font-bold uppercase tracking-wider
                                        {{ $promo->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                        {{ $promo->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>

                                <td class="wh-td text-right space-x-2 whitespace-nowrap">

                                    {{-- Tombol Edit --}}
                                    <a
                                        href="{{ route('admin.promos.edit', $promo) }}"
                                        class="wh-btn-soft !py-1.5 !px-3.5 !text-[10px]"
                                    >
                                        Edit
                                    </a>

                                    {{-- Form Hapus --}}
                                    <form
                                        id="delete-promo-{{ $promo->id }}"
                                        action="{{ route('admin.promos.destroy', $promo) }}"
                                        method="POST"
                                        class="inline"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="button"
                                            onclick="openDeleteModal(
                                                'delete-promo-{{ $promo->id }}',
                                                @js($promo->nama_promo),
                                                @js($promo->kode_promo)
                                            )"
                                            class="wh-btn-danger !py-1.5 !px-3.5 !text-[10px]"
                                        >
                                            Hapus
                                        </button>
                                    </form>

                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="8" class="px-5 py-10 text-center text-sm font-semibold text-[#6C8281]">
                                    Belum ada kode promo yang dibuat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Pagination --}}
        <div>
            {{ $promos->links() }}
        </div>

    </div>

    {{-- CUSTOM POPUP HAPUS PROMO --}}
    <div
        id="deletePromoModal"
        class="fixed inset-0 z-[9999] hidden items-center justify-center bg-[#142524]/60 px-4 backdrop-blur-sm"
        role="dialog"
        aria-modal="true"
        aria-labelledby="deletePromoTitle"
        aria-hidden="true"
    >

        <div
            id="deletePromoDialog"
            class="w-full max-w-md overflow-hidden rounded-3xl bg-white shadow-2xl"
        >

            {{-- Bagian Atas Popup --}}
            <div class="px-7 pt-8 pb-6 text-center">

                {{-- Ikon Hapus --}}
                <div class="mx-auto mb-5 flex h-20 w-20 items-center justify-center rounded-full bg-rose-50">
                    <div class="flex h-14 w-14 items-center justify-center rounded-full bg-rose-100">
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="30"
                            height="30"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="#E04444"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <path d="M3 6h18"/>
                            <path d="M8 6V4h8v2"/>
                            <path d="m19 6-1 14H6L5 6"/>
                            <path d="M10 11v5"/>
                            <path d="M14 11v5"/>
                        </svg>
                    </div>
                </div>

                <h2
                    id="deletePromoTitle"
                    class="text-xl font-extrabold tracking-tight text-[#2A3E3D]"
                >
                    Hapus Promo?
                </h2>

                <p class="mt-3 text-sm leading-6 text-[#6C8281]">
                    Apakah kamu yakin ingin menghapus promo ini?
                    Promo yang sudah dihapus tidak dapat dikembalikan.
                </p>

                {{-- Informasi Promo --}}
                <div class="mt-5 rounded-2xl border border-[#EAF1F1] bg-[#F7FAFA] px-4 py-3 text-left">
                    <p class="text-[10px] font-bold uppercase tracking-widest text-[#8A9B9A]">
                        Promo yang akan dihapus
                    </p>

                    <p id="deletePromoName" class="mt-1 font-extrabold text-[#2A3E3D]">
                        -
                    </p>

                    <p id="deletePromoCode" class="mt-1 text-xs font-bold tracking-wider text-[#D59E34]">
                        -
                    </p>
                </div>

            </div>

            {{-- Tombol Popup --}}
            <div class="flex gap-3 border-t border-[#EAF1F1] bg-[#FAFCFC] px-7 py-5">

                <button
                    type="button"
                    onclick="closeDeleteModal()"
                    class="flex-1 rounded-xl border border-[#DCE7E6] bg-white px-4 py-3 text-sm font-bold text-[#54706F] transition hover:bg-[#F0F5F4]"
                >
                    Batal
                </button>

                <button
                    type="button"
                    id="confirmDeleteButton"
                    onclick="confirmDeletePromo()"
                    class="flex-1 rounded-xl bg-[#D93645] px-4 py-3 text-sm font-bold text-white shadow-md shadow-rose-200 transition hover:bg-[#BE2938] active:scale-[0.98]"
                >
                    Ya, Hapus
                </button>

            </div>

        </div>
    </div>

    {{-- Script Popup --}}
    <script>
        let selectedDeleteForm = null;

        function openDeleteModal(formId, promoName, promoCode) {
            selectedDeleteForm = document.getElementById(formId);

            if (!selectedDeleteForm) {
                return;
            }

            document.getElementById('deletePromoName').textContent = promoName;
            document.getElementById('deletePromoCode').textContent = promoCode;

            const modal = document.getElementById('deletePromoModal');

            modal.classList.remove('hidden');
            modal.classList.add('flex');
            modal.setAttribute('aria-hidden', 'false');

            document.body.style.overflow = 'hidden';

            document.getElementById('confirmDeleteButton').focus();
        }

        function closeDeleteModal() {
            const modal = document.getElementById('deletePromoModal');

            modal.classList.add('hidden');
            modal.classList.remove('flex');
            modal.setAttribute('aria-hidden', 'true');

            document.body.style.overflow = '';

            selectedDeleteForm = null;
        }

        function confirmDeletePromo() {
            if (selectedDeleteForm) {
                selectedDeleteForm.submit();
            }
        }

        // Tutup popup jika pengguna menekan area luar popup.
        document.getElementById('deletePromoModal').addEventListener('click', function(event) {
            if (event.target === this) {
                closeDeleteModal();
            }
        });

        // Tutup popup menggunakan tombol Escape.
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeDeleteModal();
            }
        });
    </script>

</x-app-layout>
