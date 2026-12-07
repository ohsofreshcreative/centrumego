<!-- pricing -->
<section
	data-gsap-anim="section"
	@if (!empty($section_id)) id="{{ $section_id }}" @endif
	@class([
		'b-pricing relative py-16 md:py-24',
		'!pt-0' => $nomt,
		$sectionClass => filled($sectionClass),
		$section_class => filled($section_class),
	])>
	@php($hasText = !empty($g_pricing['text']))
	<div class="__wrapper c-main">
		@if (!empty($g_pricing['header']) && !$hasText)
			<h2 data-gsap-element="header" class="__header mb-8 text-center text-primary md:mb-12">
				{{ $g_pricing['header'] }}
			</h2>
		@endif

		@if (!empty($r_plans))
			<div data-gsap-element="grid-layout" @class([
				'__grid grid grid-cols-1',
				'gap-6 md:grid-cols-2' => !$hasText,
				'overflow-hidden rounded-3xl lg:grid-cols-2' => $hasText,
			])>
				@if ($hasText)
					<div class="__intro flex flex-col justify-center bg-primary p-8 md:p-12 lg:p-16">
						@if (!empty($g_pricing['header']))
							<h2 data-gsap-element="header" class="__header mb-6 !text-white">{{ $g_pricing['header'] }}</h2>
						@endif
						<div data-gsap-element="txt" class="__txt flex flex-col gap-4 text-lg leading-relaxed text-white">
							{!! $g_pricing['text'] !!}
						</div>
					</div>
				@endif
				@foreach ($r_plans as $plan)
					<article
						data-gsap-element="card"
						@class([
							'__plan relative flex flex-col bg-white',
							'rounded-3xl border-2 border-transparent p-6 md:p-8' => !$hasText,
							'justify-center p-8 md:p-12 lg:p-16' => $hasText,
							'border-primary' => !$hasText && !empty($plan['recommended']),
						])>
						@if (!empty($plan['label']) || !empty($plan['recommended']))
							<div class="flex justify-between items-center min-h-8">
								@if (!empty($plan['label']))
									<p class="__label mb-6 text-xs font-bold uppercase leading-none tracking-wider text-third">{{ $plan['label'] }}</p>
								@endif
								@if (!empty($plan['recommended']))
									<span class="__recommended rounded-full bg-third px-4 py-2 text-xs font-bold leading-none text-white">Polecane</span>
								@endif
							</div>
						@endif

						@if (!empty($plan['title']))
							<h5 class="__title mb-6 text-2xl leading-tight text-primary md:text-3xl">{{ $plan['title'] }}</h5>
						@endif

						@if (!empty($plan['r_features']))
							<div class="__features mb-6">
								@foreach ($plan['r_features'] as $feature)
									<div @class([
										'__feature flex items-start gap-4 leading-relaxed text-primary',
										$hasText ? 'text-base' : 'text-sm',
										'justify-between' => !empty($feature['price']),
										'mt-3' => ! $loop->first && !$hasText,
										'mt-5' => ! $loop->first && $hasText,
									])>
										@if (empty($feature['price']))
											<span class="__check inline-flex size-6 shrink-0 items-center justify-center rounded-full bg-primary text-white">
												<svg width="12" height="12" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 8.5 6.5 12 13 4.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
											</span>
										@endif
										@if (!empty($feature['label']))
											<span>{{ $feature['label'] }}</span>
										@endif
										@if (!empty($feature['price']))
											<strong @class([
												'shrink-0 whitespace-nowrap text-right font-bold',
												!empty($feature['included']) ? 'text-third' : 'text-primary',
											])>
												{{ $feature['price'] }}
											</strong>
										@endif
									</div>
								@endforeach
							</div>
						@endif

						<div class="__footer mt-8 flex flex-col items-start gap-6 border-t border-primary-lighter pt-6 sm:flex-row sm:items-center sm:justify-between">
							@if (!empty($plan['total_price']))
								<strong class="__total-price font-header text-4xl font-medium leading-none whitespace-nowrap text-primary">{{ $plan['total_price'] }}</strong>
							@endif
							@if (!empty($plan['button']))
								<x-button
									:href="$plan['button']['url']"
									variant="third"
									data-gsap-element="btn"
									:target="$plan['button']['target'] ?? '_self'">
									{{ $plan['button']['title'] }}
								</x-button>
							@endif
						</div>
					</article>
				@endforeach
			</div>
		@endif
	</div>
</section>