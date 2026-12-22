<div class="min-h-screen bg-white dark:bg-[#0a0a0a]"
  x-data="{
    sidebarOpen: false,
    searchOpen: false,
    darkMode: true
  }"
  x-init="
    darkMode = localStorage.getItem('darkMode') !== 'false';
    document.documentElement.classList.toggle('dark', darkMode);

    $watch('darkMode', value => {
      localStorage.setItem('darkMode', value);
      document.documentElement.classList.toggle('dark', value);
    });
  ">
  <nav class="fixed top-0 left-0 right-0 z-50 bg-white/95 dark:bg-[#0a0a0a]/95 backdrop-blur-md border-b border-gray-200 dark:border-[#333333]/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between h-16">
        <div class="flex-shrink-0">
          <a
            href="{{ route('home') }}"
            wire:navigate
            aria-label="Laracord"
          >
            <x-logo size="xl" class="text-black/70 dark:text-white/80" />
          </a>
        </div>

        <div class="hidden md:flex flex-1 max-w-xl mx-8">
          <x-docs-search :version="$version" class="w-full" />
        </div>

        <div class="flex items-center gap-1 sm:gap-4">
          <button
            @click="sidebarOpen = !sidebarOpen"
            aria-label="Toggle sidebar menu"
            class="lg:hidden inline-flex items-center justify-center w-9 h-9 rounded-lg hover:bg-gray-200 dark:hover:bg-[#1a1a1a] transition-colors"
          >
            <x-lucide-menu class="w-5 h-5 text-gray-600 dark:text-white/80" />
          </button>

          <button
            @click="searchOpen = !searchOpen"
            aria-label="Toggle search"
            class="md:hidden inline-flex items-center justify-center w-9 h-9 rounded-lg hover:bg-gray-200 dark:hover:bg-[#1a1a1a] transition-colors"
          >
            <x-lucide-search class="w-5 h-5 text-gray-600 dark:text-white/80" />
          </button>

          <button
            @click="darkMode = !darkMode"
            class="hidden lg:inline-flex items-center justify-center w-9 h-9 rounded-lg hover:bg-gray-200 dark:hover:bg-[#1a1a1a] transition-colors"
            title="Toggle theme"
          >
            <x-lucide-moon x-show="darkMode" class="w-5 h-5 text-gray-600 dark:text-white/80" />
            <x-lucide-sun x-show="!darkMode" class="w-5 h-5 text-gray-600 dark:text-white/80" />
          </button>

          <div class="relative" x-data="{ open: false }">
            <button
              @click="open = !open"
              @click.away="open = false"
              class="inline-flex items-center gap-1 px-2 py-2 sm:gap-2 sm:px-3 text-sm font-medium whitespace-nowrap text-gray-600 dark:text-white/80 hover:text-gray-800 dark:hover:text-white hover:bg-gray-200 dark:hover:bg-[#1a1a1a] rounded-lg transition-all duration-200"
            >
              <span><span class="sr-only sm:not-sr-only">Version</span> {{ $version }}</span>
              <span :class="{ 'rotate-180': open }" class="transition-transform duration-200">
                <x-lucide-chevron-down class="w-4 h-4" />
              </span>
            </button>

            <div
              x-show="open"
              x-transition:enter="transition ease-out duration-200"
              x-transition:enter-start="opacity-0 translate-y-1"
              x-transition:enter-end="opacity-100 translate-y-0"
              x-transition:leave="transition ease-in duration-150"
              x-transition:leave-start="opacity-100 translate-y-0"
              x-transition:leave-end="opacity-0 translate-y-1"
              class="absolute top-full right-0 mt-2 w-32 bg-white dark:bg-[#1a1a1a] border border-gray-300 dark:border-[#333333]/50 rounded-xl shadow-2xl overflow-hidden"
            >
              @foreach ($versions as $v => $url)
                <div class="py-2">
                  <a
                    href="{{ $url }}"
                    wire:navigate
                    @class([
                      'block px-4 py-2.5 text-sm transition-colors',
                      'text-primary-500 bg-primary-500/10' => $v === $page->version,
                      'text-gray-600 dark:text-white/70 hover:text-gray-800 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-[#2a2a2a]' => $v !== $page->version,
                    ])
                  >
                    Version {{ $v }}
                  </a>
                </div>
              @endforeach
            </div>
          </div>

          <a
            href="https://github.com/laracord/laracord"
            target="_blank"
            rel="noopener noreferrer"
            aria-label="GitHub"
            class="hidden min-[22rem]:inline-flex items-center justify-center w-9 h-9 rounded-lg hover:bg-gray-200 dark:hover:bg-[#1a1a1a] transition-colors"
          >
            <x-lucide-github class="w-5 h-5 text-gray-600 dark:text-white/80" />
          </a>
        </div>
      </div>
    </div>
  </nav>

  <div
    x-show="sidebarOpen"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-300"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    class="fixed inset-0 z-40 lg:hidden"
    @click="sidebarOpen = false"
  >
    <div class="fixed inset-0 bg-black/50 backdrop-blur-sm"></div>
  </div>

  <aside
    x-show="sidebarOpen"
    x-transition:enter="transition ease-out duration-300 transform"
    x-transition:enter-start="-translate-x-full"
    x-transition:enter-end="translate-x-0"
    x-transition:leave="transition ease-in duration-300 transform"
    x-transition:leave-start="translate-x-0"
    x-transition:leave-end="-translate-x-full"
    class="fixed top-16 left-0 bottom-0 z-50 w-80 bg-white dark:bg-[#0a0a0a] border-r border-gray-300 dark:border-[#333333]/50 lg:hidden"
  >
    <div class="h-full overflow-y-auto p-6 scrollbar-thin scrollbar-track-transparent scrollbar-thumb-gray-300 dark:scrollbar-thumb-white/10 hover:scrollbar-thumb-gray-400 dark:hover:scrollbar-thumb-white/20">
      <nav>
        <ul class="space-y-5 pb-8">
          @foreach ($menu as $group => $items)
            <li>
              <h3 class="text-xs font-bold uppercase tracking-wider text-gray-500 dark:text-white/40 mb-2">
                {{ $group }}
              </h3>

              @if ($items)
                <ul class="space-y-0.5">
                  @foreach ($items as $item)
                    <li>
                      <a
                        @class([
                          'block px-3 py-1.5 text-sm rounded-md transition-colors',
                          'bg-primary-500/10 text-primary-500' => request()->url() === route('docs.show', ['version' => $version, 'page' => $item['slug']]),
                          'text-gray-600 dark:text-white/70 hover:text-gray-800 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-[#1a1a1a]' => request()->url() !== route('docs.show', ['version' => $version, 'page' => $item['slug']]),
                        ])
                        wire:navigate
                        href="{{ route('docs.show', ['version' => $version, 'page' => $item['slug']]) }}"
                        @click="sidebarOpen = false"
                      >
                        {{ $item['title'] }}
                      </a>
                    </li>
                  @endforeach
                </ul>
              @endif
            </li>
          @endforeach
        </ul>
      </nav>

      <div class="mt-3 pt-3 border-t border-gray-200 dark:border-[#333333]/50">
        <button
          @click="darkMode = !darkMode"
          class="w-full flex items-center justify-center gap-2 px-3 py-2 text-sm font-medium text-gray-600 dark:text-white/70 hover:text-gray-800 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-[#1a1a1a] rounded-lg transition-colors"
          title="Toggle theme"
        >
          <x-lucide-moon x-show="darkMode" class="w-4 h-4" />
          <x-lucide-sun x-show="!darkMode" class="w-4 h-4" />
          <span x-show="darkMode">Dark mode</span>
          <span x-show="!darkMode">Light mode</span>
        </button>
      </div>
    </div>
  </aside>

  <div
    x-show="searchOpen"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-300"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    class="fixed inset-0 z-40 md:hidden"
    @click="searchOpen = false"
  >
    <div class="fixed inset-0 bg-black/50 backdrop-blur-sm"></div>
  </div>

  <div
    x-show="searchOpen"
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="opacity-0 scale-95"
    x-transition:enter-end="opacity-100 scale-100"
    x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="opacity-100 scale-100"
    x-transition:leave-end="opacity-0 scale-95"
    class="fixed top-16 left-0 right-0 z-50 bg-white dark:bg-[#0a0a0a] border-b border-gray-200 dark:border-[#333333]/50 md:hidden"
  >
    <div class="p-4">
      <x-docs-search :version="$version" />
    </div>
  </div>

  <div class="pt-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-12">
      <div class="grid grid-cols-1 gap-y-8 lg:gap-x-12 lg:grid-cols-[13rem_minmax(0,1fr)] xl:grid-cols-[13rem_minmax(0,1fr)_13rem]">
        <div class="hidden lg:block">
          <div class="sticky top-24 h-[calc(100vh-6rem)] overflow-y-auto pr-2 scrollbar-thin scrollbar-track-transparent scrollbar-thumb-gray-300 dark:scrollbar-thumb-white/10 hover:scrollbar-thumb-gray-400 dark:hover:scrollbar-thumb-white/20">
            <nav>
              <ul class="space-y-5 pb-8">
                @foreach ($menu as $group => $items)
                  <li>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-gray-500 dark:text-white/40 mb-2">
                      {{ $group }}
                    </h3>

                    @if ($items)
                      <ul class="space-y-0.5">
                        @foreach ($items as $item)
                          <li>
                            <a
                              @class([
                                'block px-3 py-1.5 text-sm rounded-md transition-colors',
                                'bg-primary-500/10 text-primary-500' => request()->url() === route('docs.show', ['version' => $version, 'page' => $item['slug']]),
                                'text-gray-600 dark:text-white/70 hover:text-gray-800 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-[#1a1a1a]' => request()->url() !== route('docs.show', ['version' => $version, 'page' => $item['slug']]),
                              ])
                              wire:navigate
                              href="{{ route('docs.show', ['version' => $version, 'page' => $item['slug']]) }}"
                            >
                              {{ $item['title'] }}
                            </a>
                          </li>
                        @endforeach
                      </ul>
                    @endif
                  </li>
                @endforeach
              </ul>
            </nav>
          </div>
        </div>

        <div class="min-w-0">
          <div class="max-w-3xl">
            <h1 class="text-3xl md:text-4xl font-bold tracking-tight text-primary-500 mb-6">
              {{ $page->title }}
            </h1>

            <div
              class="xl:hidden mb-8"
              x-data="tableOfContents()"
              x-init="generateToc()"
            >
              <div x-show="headings.length > 0" class="bg-gray-50 dark:bg-[#1a1a1a] rounded-lg p-4 border border-gray-200 dark:border-[#333333]/50">
                <h3 class="flex items-center gap-2 text-sm font-medium text-gray-900 dark:text-white mb-3">
                  <x-lucide-list class="w-4 h-4 opacity-60" />
                  On this page
                </h3>

                <nav>
                  <ul class="text-[0.8125rem]">
                    <template x-for="heading in headings" :key="heading.id">
                      <li>
                        <a
                          :href="'#' + heading.id"
                          @click.prevent="scrollToHeading(heading.id)"
                          :class="{
                            'text-primary-500 dark:text-primary-400': activeHeading === heading.id,
                            'text-gray-600 dark:text-white/70': activeHeading !== heading.id,
                            'pl-4': heading.level > 2
                          }"
                          class="flex items-center gap-2 py-1 hover:text-primary-500 dark:hover:text-primary-500 transition-colors"
                        >
                          <span class="text-primary-500 text-xs">#</span>
                          <span x-text="heading.text"></span>
                        </a>
                      </li>
                    </template>
                  </ul>
                </nav>
              </div>
            </div>

            <div id="content" x-data="codeBlocks()" x-init="addCopyButtons()" class="prose max-w-none
              prose-headings:text-gray-900 dark:prose-headings:text-white prose-headings:font-semibold
              prose-h2:text-2xl prose-h2:mt-10 prose-h2:mb-4
              prose-h3:text-lg prose-h3:mt-8 prose-h3:mb-3
              prose-p:text-gray-700 dark:prose-p:text-white/80 prose-p:my-4
              prose-a:text-primary-500 prose-a:no-underline prose-a:font-medium prose-a:transition-colors prose-a:hover:text-primary-400
              prose-strong:text-gray-900 dark:prose-strong:text-white prose-strong:font-semibold
              prose-ul:text-gray-700 dark:prose-ul:text-white/80 prose-li:text-gray-700 dark:prose-li:text-white/80 prose-ul:my-4 prose-li:my-1 prose-img:rounded-lg"
            >
              {!! $page->html !!}
            </div>

            <div class="mt-12 pt-6 border-t border-gray-200 dark:border-[#333333]/25">
              <a
                class="inline-flex items-center gap-2 text-sm text-gray-500 dark:text-white/50 dark:hover:text-primary-500 hover:text-primary-500 transition-colors group"
                href="https://github.com/laracord/laracord.com/blob/main/content/docs/{{ $version }}/{{ $page->slug }}.md"
                target="_blank"
                rel="noopener noreferrer"
              >
                <x-lucide-github class="w-4 h-4" />
                <span>Help us improve this page</span>
                <x-lucide-arrow-up-right class="w-3 h-3 opacity-0 group-hover:opacity-100 transition-opacity" />
              </a>
            </div>
          </div>
        </div>

        <div class="hidden xl:block"
          x-data="tableOfContents()"
          x-init="generateToc()"
        >
          <div class="sticky top-24 h-[calc(100vh-6rem)] overflow-y-auto scrollbar-thin scrollbar-track-transparent scrollbar-thumb-gray-300 dark:scrollbar-thumb-white/10 hover:scrollbar-thumb-gray-400 dark:hover:scrollbar-thumb-white/20">
            <div x-show="headings.length > 0" class="space-y-3">
              <h3 class="flex items-center gap-2 text-sm font-medium text-gray-900 dark:text-white">
                <x-lucide-list class="w-4 h-4 opacity-60" />
                On this page
              </h3>

              <nav>
                <ul class="text-[0.8125rem]">
                  <template x-for="heading in headings" :key="heading.id">
                    <li>
                      <a
                        :href="'#' + heading.id"
                        @click.prevent="scrollToHeading(heading.id)"
                        :class="{
                          'text-primary-500 dark:text-primary-400': activeHeading === heading.id,
                          'text-gray-600 dark:text-white/70': activeHeading !== heading.id,
                          'pl-4': heading.level > 2
                        }"
                        class="block py-1 hover:text-primary-500 dark:hover:text-primary-400 transition-colors"
                        x-text="heading.text"
                      ></a>
                    </li>
                  </template>
                </ul>
              </nav>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <x-footer />

  @pushOnce('scripts')
    <script>
      function codeBlocks() {
        return {
          addCopyButtons() {
            if (!navigator.clipboard) return;

            this.$el.querySelectorAll('pre').forEach((pre) => {
              const wrapper = document.createElement('div');
              const button = document.createElement('button');

              wrapper.className = 'code-block';

              button.type = 'button';
              button.textContent = 'Copy';

              button.addEventListener('click', async () => {
                await navigator.clipboard.writeText(pre.textContent);

                button.textContent = 'Copied';

                setTimeout(() => (button.textContent = 'Copy'), 2000);
              });

              pre.replaceWith(wrapper);
              wrapper.append(pre, button);
            });
          },
        }
      }

      function tableOfContents() {
        return {
          headings: [],
          activeHeading: null,
          observer: null,

          generateToc() {
            const content = document.getElementById('content');

            if (!content) return;

            const headingElements = content.querySelectorAll('h2, h3');

            this.headings = Array.from(headingElements).map((heading, index) => {
              const level = parseInt(heading.tagName.charAt(1));
              const text = heading.textContent.trim().replace(/^#+\s*/, '');
              const id = heading.id || `heading-${index}`;

              if (!heading.id) {
                heading.id = id;
              }

              return { id, text, level, element: heading };
            });

            this.$nextTick(() => {
              this.setupIntersectionObserver();
            });
          },

          scrollToHeading(id) {
            const element = document.getElementById(id);

            if (element) {
              element.scrollIntoView({
                behavior: 'smooth',
                block: 'start',
                inline: 'nearest'
              });
            }
          },

          setupIntersectionObserver() {
            if (this.observer) {
              this.observer.disconnect();
            }

            this.observer = new IntersectionObserver((entries) => {
              entries.forEach(entry => {
                if (entry.isIntersecting) {
                  this.activeHeading = entry.target.id;
                }
              });
            }, {
              rootMargin: '-10% 0% -85% 0%',
              threshold: 0.1
            });

            this.headings.forEach(heading => {
              if (heading.element) {
                this.observer.observe(heading.element);
              }
            });
          }
        }
      }
    </script>
  @endPushOnce
</div>
