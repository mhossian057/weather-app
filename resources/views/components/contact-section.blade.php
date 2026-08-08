<section id="contact" class="card contact-card">
    <div class="contact-head">
        <div class="badge">Contact Us</div>
        <h2>Have a question or feedback?</h2>
        <p>Drop us a line — we'll reply to the email you provide below.</p>
    </div>

    @if(session('contact_status'))
        <div class="contact-success">
            {{ session('contact_status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('contact.store') }}#contact" class="contact-form" novalidate>
        @csrf

        <div class="contact-row">
            <div class="contact-field">
                <label for="contact-name">Name</label>
                <input
                    type="text"
                    id="contact-name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Your full name"
                    required
                >
                @error('name')
                    <small class="contact-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="contact-field">
                <label for="contact-email">Email</label>
                <input
                    type="email"
                    id="contact-email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="you@example.com"
                    required
                >
                @error('email')
                    <small class="contact-error">{{ $message }}</small>
                @enderror
            </div>
        </div>

        <div class="contact-field">
            <label for="contact-message">Message</label>
            <textarea
                id="contact-message"
                name="message"
                rows="4"
                placeholder="How can we help?"
                required
            >{{ old('message') }}</textarea>
            @error('message')
                <small class="contact-error">{{ $message }}</small>
            @enderror
        </div>

        <button type="submit">Send Message</button>
    </form>
</section>
