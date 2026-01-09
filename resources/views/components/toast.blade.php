<div x-data="{ show: false, message: '', type: 'success' }"
    x-on:toast-notification.window="show = true; message = $event.detail.message; type = $event.detail.type; setTimeout(() => show = false, 3000)"
    class="fixed bottom-5 right-5 z-50">
    <div x-show="show" x-transition
        :class="{ 'bg-green-500': type === 'success', 'bg-red-500': type === 'error', 'bg-blue-500': type === 'info' }"
        class="text-white px-6 py-3 rounded-lg shadow-lg flex items-center space-x-3">
        <span x-text="message"></span>
        <button @click="show = false" class="text-white font-bold">&times;</button>
    </div>
</div>

@if(session('success'))
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            window.dispatchEvent(new CustomEvent('toast-notification', {
                detail: { message: "{{ session('success') }}", type: 'success' }
            }));
        });
    </script>
@endif

@if(session('error'))
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            window.dispatchEvent(new CustomEvent('toast-notification', {
                detail: { message: "{{ session('error') }}", type: 'error' }
            }));
        });
    </script>
@endif