<section class="section contact" id="kontak">
    <div class="container contact-grid">
        <div>
            <p class="eyebrow">Kontak</p>
            <h2>Konsultasikan kebutuhan seal dan sparepart Anda.</h2>
            <p>Isi form berikut atau hubungi kami melalui WhatsApp untuk respons lebih cepat.</p>
            <div class="contact-list">
                <p><strong>Alamat:</strong> {{ $profile?->address ?? 'Ketintang Barat 3 No. 182, Surabaya' }}</p>
                <p><strong>Telepon:</strong> {{ $profile?->phone ?? '08xx-xxxx-xxxx' }}</p>
                <p><strong>Email:</strong> {{ $profile?->email ?? 'info@domain-anda.com' }}</p>
                <p><strong>Jam:</strong> {{ $profile?->business_hours ?? 'Senin - Sabtu, 08.00 - 17.00 WIB' }}</p>
            </div>
            @if($profile?->whatsapp)
                <a class="btn primary" href="https://wa.me/{{ $profile->whatsapp }}" target="_blank" rel="noopener">Chat WhatsApp</a>
            @endif
        </div>
        <form class="contact-form" method="POST" action="{{ route('contact.store') }}">
            @csrf
            <label>Nama <input type="text" name="name" value="{{ old('name') }}" required></label>
            <label>Email <input type="email" name="email" value="{{ old('email') }}"></label>
            <label>No. HP / WhatsApp <input type="text" name="phone" value="{{ old('phone') }}"></label>
            <label>Produk
                <select name="product_id">
                    <option value="">Pilih produk jika ada</option>
                    @foreach($products ?? [] as $product)
                        <option value="{{ $product->id }}" @selected(old('product_id') == $product->id)>{{ $product->name }}</option>
                    @endforeach
                </select>
            </label>
            <label>Subjek <input type="text" name="subject" value="{{ old('subject') }}" placeholder="Contoh: Permintaan penawaran O-Ring"></label>
            <label>Pesan <textarea name="message" rows="5" required>{{ old('message') }}</textarea></label>
            <button class="btn primary" type="submit">Kirim Pesan</button>
        </form>
    </div>
</section>
