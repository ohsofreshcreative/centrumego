<!-- breakdown -->
<section
	data-gsap-anim="section"
	@if (!empty($section_id)) id="{{ $section_id }}" @endif
	@class([
		'b-breakdown relative py-16 md:py-24',
		'!pt-0' => $nomt,
		$sectionClass => filled($sectionClass),
		$section_class => filled($section_class),
	])>
	<div class="__wrapper c-main">
		<div @class([
			'__intro grid grid-cols-1 items-start gap-6 md:grid-cols-2 md:gap-10',
			'rounded-3xl bg-white p-8 md:p-12 lg:gap-16' => empty($r_items),
		])>
			<div>
				@if (!empty($g_breakdown['eyebrow']))
					<p data-gsap-element="eyebrow" class="__eyebrow !mb-6 inline-flex rounded-full bg-primary px-4 py-2 text-xs font-bold uppercase leading-none tracking-wider text-white">
						{{ $g_breakdown['eyebrow'] }}
					</p>
				@endif

				@if (!empty($g_breakdown['header']))
					<h2 data-gsap-element="header" class="__title m-0 text-primary">
						{{ $g_breakdown['header'] }}
					</h2>
				@endif
			</div>

			@if (!empty($g_breakdown['txt']))
				<div data-gsap-element="txt" @class([
					'__intro-txt text-lg leading-relaxed text-primary',
					'md:pt-13' => !empty($g_breakdown['eyebrow']),
				])>
					{!! nl2br(e($g_breakdown['txt'])) !!}
				</div>
			@endif
		</div>

		@if (!empty($r_items))
			<div data-gsap-element="grid-layout" class="__grid mt-10 grid grid-cols-1 gap-6 md:grid-cols-2">
				@foreach ($r_items as $item)
					<article data-gsap-element="card" class="__card flex flex-col rounded-3xl bg-white p-6 md:p-8">
						<div class="__card-top flex items-center gap-4">
							<span class="__number inline-flex size-12 shrink-0 items-center justify-center rounded-full bg-primary text-lg font-bold leading-none text-white">{{ $loop->iteration }}</span>
							@if (!empty($item['title']))
								<p class="__card-title text-h6 m-0 text-primary">{{ $item['title'] }}</p>
							@endif
							@if (!empty($item['price']))
								<strong class="__card-price ml-auto font-header text-h5 font-medium leading-none whitespace-nowrap !text-primary">{{ $item['price'] }}</strong>
							@endif
						</div>

						@if (!empty($item['calculation']))
							<div class="__calculation mt-6 rounded-r-xl border-l-4 border-third bg-section-light px-4 py-3 text-base leading-normal text-primary">{!! nl2br(e($item['calculation'])) !!}</div>
						@endif

						@if (!empty($item['txt']))
							<div class="__card-txt mt-4 text-sm leading-relaxed text-primary">{!! nl2br(e($item['txt'])) !!}</div>
						@endif
					</article>
				@endforeach
			</div>
		@endif

		@if (!empty($total_label) || !empty($total_price))
			<div data-gsap-element="total" class="__total mt-4 flex flex-col items-start gap-3 rounded-xl bg-primary px-6 py-5 text-md font-bold leading-normal text-white sm:flex-row sm:items-center justify-center sm:gap-5">
				@if (!empty($total_label))
					<span>{{ $total_label }}</span>
				@endif
				@if (!empty($total_price))
					<strong class="font-header text-3xl font-medium leading-none whitespace-nowrap">{{ $total_price }}</strong>
				@endif
			</div>
		@endif
	</div>
</section>