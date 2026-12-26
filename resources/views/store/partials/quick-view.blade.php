<div id="quick-view-modal" class="fixed inset-0 z-[90] hidden items-center justify-center p-4">
    <div class="absolute inset-0 bg-black/60" data-close-quick-view></div>
    <div class="relative bg-white w-full max-w-3xl max-h-[90vh] overflow-y-auto admin-scroll grid md:grid-cols-2">
        <button type="button" data-close-quick-view class="absolute top-2 right-3 z-10 text-3xl leading-none text-ink hover:opacity-60">&times;</button>
        <img id="qv-image" src="{{ asset('images/catalog/p001.jpg') }}" alt="" class="w-full aspect-[3/4] object-cover bg-surface">
        <div class="p-6 flex flex-col" id="qv-details"></div>
    </div>
</div>
