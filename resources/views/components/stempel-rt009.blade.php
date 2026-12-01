@props(['class' => ''])

<div {{ $attributes->merge(['class' => 'inline-block border-2 border-blue-800/80 text-blue-800/85 px-2.5 py-1.5 bg-white/75 select-none pointer-events-none transform -rotate-2 ' . $class]) }} style="font-family: sans-serif;">
    <div class="flex items-stretch gap-2">
        <div class="text-center pr-2 border-r border-blue-800/70">
            <div class="text-[11px] font-black tracking-wide leading-tight">RT. 09/03</div>
            <div class="border-t border-blue-800/60 my-0.5"></div>
            <div class="text-[6.5px] font-bold leading-tight">KELURAHAN PONDOK JAYA</div>
            <div class="text-[6.5px] font-bold leading-tight">KEC. CIPAYUNG</div>
        </div>
        <div class="flex flex-col justify-center text-center leading-tight">
            <span class="text-[8px] font-extrabold tracking-wide">KOTA</span>
            <span class="text-[8px] font-extrabold tracking-wide">DEPOK</span>
        </div>
    </div>
</div>
