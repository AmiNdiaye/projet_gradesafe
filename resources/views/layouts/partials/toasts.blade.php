<div x-data="toastHub()" @toast.window="push($event.detail)"
     class="fixed bottom-6 right-6 z-[60] flex flex-col gap-2 pointer-events-none">
    <template x-for="t in list" :key="t.id">
        <div x-show="true" x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-4"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="pointer-events-auto min-w-[280px] rounded-xl shadow-lg border px-4 py-3 text-sm flex items-start gap-3"
             :class="t.type === 'error' ? 'bg-red-50 border-red-200 text-red-800' : 'bg-white border-primary/30 text-slate-800'">
            <span class="material-symbols-outlined text-[18px] mt-0.5"
                  :class="t.type === 'error' ? 'text-red-600' : 'text-primary'"
                  x-text="t.type === 'error' ? 'error' : 'check_circle'"></span>
            <div class="flex-1">
                <p class="font-medium" x-text="t.message"></p>
            </div>
            <button @click="dismiss(t.id)" class="text-muted-light hover:text-slate-800">
                <span class="material-symbols-outlined text-[16px]">close</span>
            </button>
        </div>
    </template>
</div>

<script>
    function toastHub() {
        return {
            list: [],
            counter: 0,
            push(detail) {
                const id = ++this.counter;
                const message = detail?.message ?? detail?.[0] ?? 'OK';
                const type = detail?.type ?? 'success';
                this.list.push({ id, message, type });
                setTimeout(() => this.dismiss(id), 4000);
            },
            dismiss(id) {
                this.list = this.list.filter(t => t.id !== id);
            },
        };
    }
</script>
