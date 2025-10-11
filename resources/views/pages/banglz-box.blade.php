<x-layouts.user-default>
  <x-slot name="insertstyle">
    <style>
      :root{
        --gap:18px;
        --muted:#f6f6f7;
        --line:#e6e6e9;
        --accent:#8b6252;
      }
      .builder {
        display: grid;
        grid-template-columns: 1.6fr 1fr;
        gap: var(--gap);
        align-items:start;
        margin-bottom: 20px;
      }
      .panel { background:#fff; border:1px solid var(--line); border-radius:12px; padding:16px;height: 100%; }
      .box-grid { display:grid; grid-template-columns: repeat(3, 1fr); gap:10px; }
      .slot { position:relative; border:1px dashed var(--line); border-radius:10px; height:100px; display:flex; align-items:center; justify-content:center; overflow:hidden; }
      .slot img { width:100%; height:100%; object-fit:contain; border-radius:10px; }
      .slot .empty-label { color:#888; font-size:13px; }
      .slot .remove {
        position:absolute; top:6px; right:6px;
        background:rgba(0,0,0,0.6); color:#fff;
        width:22px; height:22px; border-radius:50%;
        display:flex; align-items:center; justify-content:center;
        font-size:13px; cursor:pointer; border:0;
      }
      .pill-row { display:flex; gap:8px; flex-wrap:wrap; }
      .pill { padding:8px 12px; border-radius:999px; border:1px solid var(--line); background:#fff; cursor:pointer; }
      .pill.is-active { background:var(--accent); color:#fff; border-color:var(--accent); }
      .swatch-bar {
        /* position: sticky; */
        bottom: 0;
        left: 0;
        right: 0;
        background: #fff;
        border-top: 1px solid var(--line);
        padding: 12px;
        max-height: 350px;
        overflow-y: auto;
        z-index: 50;
        margin-top: 20px;
      }
      .swatch-grid { display:grid; grid-template-columns: repeat(auto-fill, minmax(100px, 1fr)); gap: 10px; }
      .swatch-wrap { text-align:center; }
      .swatch {
        width: 100%;
        height: 100px;
        border-radius: 10px;
        border: 2px solid transparent;
        background-position: center;
        background-size: cover;
        cursor: pointer;
      }
      .swatch:hover { border-color:var(--accent); }
      .swatch-label { font-size:12px; margin-top:4px; color:#333; }
      .actions { display:flex; gap:10px; margin-top:12px; }
      .btn { padding:10px 14px; border-radius:8px; border:0; cursor:pointer; background:var(--accent); color:#fff; }
      .btn.ghost { background:#fff; color:var(--accent); border:1px solid var(--line); }
      @media (max-width:900px){ .builder { grid-template-columns: 1fr; } }
      .emptybox-inner-section{ display:flex;justify-content:space-between;align-items:center;margin-bottom:20px; }
    </style>
  </x-slot>

  <x-slot name="content">
    <div class="banglz-box-main-section">
      <h2>Build Your Bangle Box</h2>

      <form id="bangleForm"  action="#">
        @csrf
        <input type="hidden" name="size" id="inputSize">
        <input type="hidden" name="box" id="inputBox">
        <div id="imageHiddenInputs"></div>

        <!-- progress -->
        <div class="progress-steps">
          <div class="progress-step is-active" data-step="1">
            <div class="progress-circle">1</div>
            <h1>Choose Size & Box</h1>
            <p>Most items are eligible for bundling — simply add your first piece to begin.</p>
          </div>
          <div class="progress-step" data-step="2">
            <div class="progress-circle">2</div>
            <h1>Select Your Bangles</h1>
            <p>Once you add your first eligible item, a “Bundle + Save” side window will open.</p>
          </div>
        </div>

        <div class="builder">
          <!-- LEFT -->
          <div class="panel box-section-empty">
            <div class="emptybox-inner-section">
              <strong>Your Selected Box</strong>
              <button type="button" id="clearAll" class="btn ghost">Clear All</button>
            </div>
            <div id="boxGrid" class="box-grid"></div>
          </div>

          <!-- RIGHT -->
          <aside class="panel">
            <div>
              <div class="small-heading">Select bangle size</div>
              <div id="sizeRow" class="pill-row mt-2">
                <button type="button" class="pill" data-size="2.4">2.4</button>
                <button type="button" class="pill" data-size="2.6">2.6</button>
                <button type="button" class="pill" data-size="2.8">2.8</button>
                <button type="button" class="pill" data-size="2.10">2.10</button>
              </div>
            </div>
            <div>
              <div class="small-heading">Box size</div>
              <div id="boxRow" class="pill-row">
                <button type="button" class="pill" data-box="6">6 Bangles - <small>$ 29.95 CAD</small></button>
                <button type="button" class="pill" data-box="9">9 Bangles <small>$39.95 CAD</small></button>
              </div>
            </div>

            <div class="actions">
              <button type="submit" class="btn">Add to Bag</button>
            </div>
          </aside>
        </div>

        <!-- ✅ Swatch bar full width and sticky -->
        <div class="swatch-bar panel" id="swatchBar">
          <div><strong>Colors</strong></div>
          <div id="imageStrip" class="swatch-grid"></div>
        </div>
      </form>
    </div>
  </x-slot>

  <x-slot name="insertjavascript">
       <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
      //
      const state = { size:null, box:6, slots:[] };

      const IMAGES = [
        "{{ asset('assets/images/bangls/matte-peach.avif') }}",
        "{{ asset('assets/images/bangls/matte-dark-peach.avif') }}",
        "{{ asset('assets/images/bangls/Peach with Glitter.avif') }}",
        "{{ asset('assets/images/bangls/Peach Pink with Gold Glitter.avif') }}",
        "{{ asset('assets/images/bangls/Peach with Gold Glitter.avif') }}",
        "{{ asset('assets/images/bangls/Matte Light Pink.avif') }}",
        "{{ asset('assets/images/bangls/Light Pink with Silver Glitter.webp') }}",
        "{{ asset('assets/images/bangls/Pink with Gold Glitter.avif') }}",
        "{{ asset('assets/images/bangls/Matte Pink.avif') }}",
        "{{ asset('assets/images/bangls/Matte Bright Pink.avif') }}",
        "{{ asset('assets/images/bangls/Metallic Velvet Rose.webp') }}",
        "{{ asset('assets/images/bangls/Rose with Gold Glitter.avif') }}",
        "{{ asset('assets/images/bangls/Wine with Gold Glitter.avif') }}",
        "{{ asset('assets/images/bangls/Hot Pink with Gold Glitter.avif') }}",
        "{{ asset('assets/images/bangls/Coral Matte.avif') }}",
        "{{ asset('assets/images/bangls/Matte Fuschia.avif') }}",
        "{{ asset('assets/images/bangls/Metallic Velvet Fuschia.webp') }}",
        "{{ asset('assets/images/bangls/Matte Fuchsia with Sparkles.avif') }}",
        "{{ asset('assets/images/bangls/Fuchsia with Gold Glitter.avif') }}",
        "{{ asset('assets/images/bangls/Dark Purple with Gold Glitter.avif') }}",
        "{{ asset('assets/images/bangls/Metallic Velvet Purple.webp') }}",
        "{{ asset('assets/images/bangls/Velvet Purple.webp') }}",
        "{{ asset('assets/images/bangls/Purple with Gold Glitter.avif') }}",
        "{{ asset('assets/images/bangls/Matte Lavender.avif') }}",
        "{{ asset('assets/images/bangls/Velvet Lavender.webp') }}",
        "{{ asset('assets/images/bangls/Light Purple with Silver Glitter.webp') }}",
        "{{ asset('assets/images/bangls/Matte Lilac.avif') }}",
        "{{ asset('assets/images/bangls/Metallic Velvet Lilac.webp') }}",
        "{{ asset('assets/images/bangls/Lilac with Gold Glitter.avif') }}",
        "{{ asset('assets/images/bangls/Grape with Gold Glitter.avif') }}",
        "{{ asset('assets/images/bangls/Matte Grape.avif') }}",
        "{{ asset('assets/images/bangls/Navy Blue with Gold Glitter.avif') }}",
        "{{ asset('assets/images/bangls/Matte Blue.avif') }}",
        "{{ asset('assets/images/bangls/Blue with Gold Glitter.avif') }}",
        "{{ asset('assets/images/bangls/Matte Cobalt Blue.avif') }}",
        "{{ asset('assets/images/bangls/Cobalt Blue with Gold Glitter.avif') }}",
        "{{ asset('assets/images/bangls/Matte Light Blue.avif') }}",
        "{{ asset('assets/images/bangls/Light Blue with Gold Glitter.avif') }}",
        "{{ asset('assets/images/bangls/Teal with Gold Glitter.avif') }}",
        "{{ asset('assets/images/bangls/Dark Green with Gold Glitter.avif') }}"
      ];

      const IMAGE_NAMES = [
        "Matte Peach","Matte Dark Peach","Peach with Glitter","Peach Pink with Gold Glitter",
        "Peach with Gold Glitter","Matte Light Pink","Light Pink with Silver Glitter","Pink with Gold Glitter",
        "Matte Pink","Matte Bright Pink","Metallic Velvet Rose","Rose with Gold Glitter","Wine with Gold Glitter",
        "Hot Pink with Gold Glitter","Coral Matte","Matte Fuschia","Metallic Velvet Fuschia",
        "Matte Fuchsia with Sparkles","Fuchsia with Gold Glitter","Dark Purple with Gold Glitter",
        "Metallic Velvet Purple","Velvet Purple","Purple with Gold Glitter","Matte Lavender","Velvet Lavender",
        "Light Purple with Silver Glitter","Matte Lilac","Metallic Velvet Lilac","Lilac with Gold Glitter",
        "Grape with Gold Glitter","Matte Grape","Navy Blue with Gold Glitter","Matte Blue","Blue with Gold Glitter",
        "Matte Cobalt Blue","Cobalt Blue with Gold Glitter","Matte Light Blue","Light Blue with Gold Glitter",
        "Teal with Gold Glitter","Dark Green with Gold Glitter"
      ];

      const $ = (s, r=document) => r.querySelector(s);
      const $$ = (s, r=document) => Array.from(r.querySelectorAll(s));

      function updateProgress(){
        const steps = $$(".progress-step");
        steps.forEach(s=>{ s.classList.remove("is-active","is-completed"); });

        if(state.size && state.box){
          steps[0].classList.add("is-completed");
          steps[1].classList.add("is-active");
        } else {
          steps[0].classList.add("is-active");
        }
      }

      function renderBox(){
        const grid = $("#boxGrid");
        grid.innerHTML="";
        state.slots.forEach((val,i)=>{
          const el=document.createElement('div');
          el.className='slot';
          el.dataset.index=i;

          if(val){
            const img=document.createElement('img');
            img.src=val;
            el.appendChild(img);
          } else {
            const lbl=document.createElement('div');
            lbl.className='empty-label';
            lbl.textContent='Empty';
            el.appendChild(lbl);
          }

          const rem=document.createElement('button');
          rem.className='remove'; rem.type='button'; rem.innerHTML='&times;';
          rem.addEventListener('click', ev=>{
            ev.stopPropagation();
            state.slots[i]=null;
            renderBox();
            updateProgress();
          });
          el.appendChild(rem);

          grid.appendChild(el);
        });
        updateProgress();
      }

      function renderSwatches(){
        const wrap=$("#imageStrip");
        wrap.innerHTML="";
        IMAGES.forEach((src, i)=>{
          const swatchWrap=document.createElement('div');
          swatchWrap.className="swatch-wrap";

          const b=document.createElement('button');
          b.type='button';
          b.className='swatch';
          b.style.backgroundImage=`url("${src}")`;

          b.addEventListener('click', ()=>{
            const emptyIndex = state.slots.findIndex(v => v === null);
            if(emptyIndex !== -1){
              state.slots[emptyIndex] = src;
              renderBox();
              updateProgress();
            } else {
              // alert("All slots are filled! Remove one or clear all.");
               Swal.fire({
            icon: 'warning',
            title: 'All slots are filled',
            text: 'Remove one or clear all to add another image.',
            confirmButtonText: 'OK'
          });
            }
          });

          const lbl=document.createElement('div');
          lbl.className="swatch-label";
          lbl.textContent = IMAGE_NAMES[i] || "Image " + (i+1);

          swatchWrap.appendChild(b);
          swatchWrap.appendChild(lbl);

          wrap.appendChild(swatchWrap);
        });
      }

      // controls
      $$("#sizeRow .pill").forEach(btn=>{
        btn.addEventListener('click', ()=>{
          $$("#sizeRow .pill").forEach(b=>b.classList.remove('is-active'));
          btn.classList.add('is-active');
          state.size=btn.dataset.size;
          $("#inputSize").value=state.size;
          updateProgress();
        });
      });

      $$("#boxRow .pill").forEach(btn=>{
        btn.addEventListener('click', ()=>{
          $$("#boxRow .pill").forEach(b=>b.classList.remove('is-active'));
          btn.classList.add('is-active');
          state.box = +btn.dataset.box;
          $("#inputBox").value = state.box;

          // 🔥 Resize slots, keep images
          if (state.slots.length > state.box) {
            state.slots = state.slots.slice(0, state.box);
          } else if (state.slots.length < state.box) {
            const diff = state.box - state.slots.length;
            state.slots = [...state.slots, ...Array.from({ length: diff }, () => null)];
          }

          renderBox();
          updateProgress();
        });
      });

      $("#clearAll").addEventListener('click', ()=>{
        if(state.box){
          state.slots = Array.from({ length: state.box }, () => null);
          renderBox();
          updateProgress();
        }
      });

      // $("#bangleForm").addEventListener('submit', ev=>{
      //   ev.preventDefault();
      //   const cont=$("#imageHiddenInputs"); cont.innerHTML="";
      //   state.slots.forEach((val,i)=>{
      //     const inp=document.createElement('input');
      //     inp.type='hidden';
      //     inp.name=`images[${i}]`;
      //     inp.value=val||'';
      //     cont.appendChild(inp);
      //   });
      // });
$("#bangleForm").addEventListener('submit', ev => {
  ev.preventDefault();

  // === check for empty image slots (existing behavior) ===
  const emptyIndexes = state.slots
    .map((v, i) => (v === null || v === '' ? i : -1))
    .filter(i => i !== -1);

  if (emptyIndexes.length > 0) {
    Swal.fire({
      icon: 'warning',
      title: 'Please fill all image slots',
      html: `You have <strong>${emptyIndexes.length}</strong> empty image slot(s). Please add images to all slots before submitting.`,
      confirmButtonText: 'OK'
    });
    return; // do not proceed
  }

  // === check size selection: selected button will have class "is-active" ===
  const selectedSizeBtn = document.querySelector('#sizeRow .pill.is-active');
  if (!selectedSizeBtn) {
    Swal.fire({
      icon: 'warning',
      title: 'Please select a size',
      text: 'Select a size before submitting.',
      confirmButtonText: 'OK'
    });
    return; // do not proceed
  }

  // === Original code (unchanged) ===
  const cont = $("#imageHiddenInputs"); cont.innerHTML = "";
  state.slots.forEach((val, i) => {
    const inp = document.createElement('input');
    inp.type = 'hidden';
    inp.name = `images[${i}]`;
    inp.value = val || '';
    cont.appendChild(inp);
  });

});



      // --- initialize defaults ---
      document.addEventListener("DOMContentLoaded", () => {
        const defaultBoxBtn = document.querySelector('#boxRow .pill[data-box="6"]');
        if (defaultBoxBtn) defaultBoxBtn.classList.add("is-active");
        state.slots = Array.from({ length: 6 }, () => null);
        renderBox();
        renderSwatches();
        updateProgress();
      });
    </script>
  </x-slot>
</x-layouts.user-default>
