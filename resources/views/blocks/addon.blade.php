<!-- addon -->
<section
	data-gsap-anim="section"
	@if (!empty($section_id)) id="{{ $section_id }}" @endif
	@class([
		'b-addon relative py-16 md:py-20',
		$sectionClass => filled($sectionClass),
		$section_class => filled($section_class),
	])>
	@php($hasPrice = !empty($price_label) || !empty($price))
	<div class="__wrapper c-main">
		<div @class([
			'__layout grid grid-cols-1 gap-10 items-center lg:gap-16',
			'lg:grid-cols-2' => $hasPrice,
		])>
			<div @class([
				'__content',
				'grid grid-cols-1 items-start gap-6 rounded-3xl bg-white p-8 md:p-12 lg:grid-cols-2 lg:gap-16' => !$hasPrice,
			])>
				<div class="__heading">
					@if (!$hasPrice || !empty($g_addon['label']))
						<div class="mb-6 flex items-center gap-4">
							@if (!$hasPrice)
								<span class="__icon inline-flex size-12 shrink-0 items-center justify-center rounded-full bg-third text-white">
									<svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M10 4v12M4 10h12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
								</span>
							@endif
							@if (!empty($g_addon['label']))
								<span data-gsap-element="label" @class([
									'__label inline-flex rounded-full px-4 py-2 text-xs font-bold leading-normal text-third',
									$hasPrice ? 'bg-white' : 'bg-section-light',
								])>
									{{ $g_addon['label'] }}
								</span>
							@endif
						</div>
					@endif

					@if (!empty($g_addon['header']))
						<h2 data-gsap-element="header" @class([
							'__title text-primary',
							'mb-6' => $hasPrice,
						])>
							{{ $g_addon['header'] }}
						</h2>
					@endif
				</div>

				@if (!empty($g_addon['txt']))
					<div data-gsap-element="txt" @class([
						'__txt text-lg leading-relaxed text-primary [&_p:last-child]:mb-0 [&_p]:mb-5',
						'lg:pt-18' => !$hasPrice,
					])>
						{!! $g_addon['txt'] !!}
					</div>
				@endif
			</div>

			@if ($hasPrice)
				<div data-gsap-element="card" class="__price-card flex flex-col items-center justify-center gap-4 rounded-3xl bg-white p-6 text-center md:p-8">
					@if (!empty($price_label))
						<span class="__price-label text-sm leading-normal">{{ $price_label }}</span>
					@endif
					@if (!empty($price))
						<strong class="__price font-header text-5xl font-medium leading-none whitespace-nowrap !text-primary md:text-6xl">{{ $price }}</strong>
					@endif
				</div>
			@endif
		</div>
	</div>
</section>