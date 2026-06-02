{{--
|--------------------------------------------------------------------------
| Partial: _canvas.blade.php
| Path:    resources/views/admin/pages/partials/_canvas.blade.php
|--------------------------------------------------------------------------
--}}

<main
  class="flex-1 overflow-auto relative bg-gray-200 dark:bg-gray-800"
  @click.self="selectedId = null"
  id="canvas-viewport">

  <div class="mx-auto py-8 px-4 min-h-full flex flex-col" :style="canvasContainerStyle()">

    <div
      id="canvas-root"
      class="bg-white dark:bg-gray-900 shadow-xl rounded-lg min-h-[600px] relative flex-1 transition-transform"
      :class="snapGrid ? 'snap-grid' : ''"
      :style="`${getPageBgStyle()}; font-family: ${globalStyles.fontFamily}`"
      @dragover.prevent="handleCanvasDragOver($event)"
      @drop.prevent="handleCanvasDrop($event)"
      @click="handleCanvasClick($event)"
      @dragstart="handleCanvasDragStart($event)"
      @dragend="handleCanvasDragEnd($event)"
      @contextmenu.prevent="showCanvasContextMenu($event)">

      <div>

        {{-- Empty state --}}
        <div
          x-show="components.length === 0"
          class="flex flex-col items-center justify-center py-32 text-center">
          <div class="w-20 h-20 rounded-full bg-gray-100 dark:bg-gray-800 flex items-center justify-center mb-4">
            <i class="fas fa-layer-group text-4xl text-gray-300"></i>
          </div>
          <p class="text-gray-400 font-medium mb-1">Drop widgets here to start building</p>
          <p class="text-gray-300 text-sm">Or click any widget in the left panel</p>
        </div>

        {{-- Widget list rendered by JS --}}
        <div x-html="renderCanvasList(components, 'root')"></div>

      </div>

    </div>

  </div>

</main>