<x-mail::message>
# 🎉 Welcome to Bookle Store!

Dear **{{ $user->name }}**,

We are thrilled to have you on board! Your account has been created successfully.

---

## What You Can Do:

<x-mail::panel>
📚 **Browse Books** — Explore thousands of books in PDF, Hard Copy and CD format

🛒 **Buy Books** — Add books to cart and checkout easily

⬇️ **Download PDFs** — Instant access to PDF books after payment

🏆 **Competitions** — Participate in writing competitions and win prizes
</x-mail::panel>

---

<x-mail::button :url="url('/shop')" color="success">
Start Shopping Now
</x-mail::button>

---

If you have any questions, feel free to contact us anytime.

Thanks & Regards,
**Anas Sheikh**
*Founder & Owner - Bookle Store* 🌟
</x-mail::message>