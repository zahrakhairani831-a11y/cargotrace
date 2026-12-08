@extends('layouts.app')

@section('title', 'Shipment ' . $shipment->shipment_number)
@section('page_title', 'Shipment Details: ' . $shipment->shipment_number)

@section('content')
<div class="space-y-6">
    <!-- Top Action Breadcrumbs -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center gap-2 text-xs">
            <a href="{{ route('shipments.index') }}" class="text-[#475569] hover:text-[#0F172A]">&larr; Shipments</a>
            <span class="text-[#CBD5E1]">&bull;</span>
            <span class="font-mono font-bold text-[#0F172A]">{{ $shipment->shipment_number }}</span>
            <span class="text-[#CBD5E1]">&bull;</span>
            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase
                @if($shipment->status === 'DELIVERED') bg-emerald-100 text-emerald-800 border border-emerald-300
                @elseif($shipment->status === 'IN_TRANSIT') bg-blue-100 text-blue-800 border border-blue-300
                @elseif($shipment->status === 'PICKED_UP') bg-indigo-100 text-indigo-800 border border-indigo-300
                @elseif($shipment->status === 'BOOKED') bg-amber-100 text-amber-800 border border-amber-300
                @else bg-stone-100 text-stone-800 border border-stone-300 @endif">
                {{ $shipment->status }}
            </span>
        </div>

        @if(auth()->user()->isAdmin() || auth()->user()->isOperator())
            <div class="flex items-center gap-2">
                @if(!empty($allowedTransitions))
                    <button type="button" onclick="document.getElementById('transitionModal').classList.remove('hidden')"
                        class="px-4 py-2 rounded-xl bg-[#0F172A] hover:bg-[#020617] text-white text-xs font-bold shadow-xs transition-all flex items-center gap-2">
                        <svg class="w-4 h-4 text-[#0284C7]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7"></path>
                        </svg>
                        <span>Update Status & Checkpoint</span>
                    </button>
                @endif

                <button type="button" onclick="document.getElementById('exceptionModal').classList.remove('hidden')"
                    class="px-4 py-2 rounded-xl border border-rose-300 hover:bg-rose-50 text-rose-800 text-xs font-bold transition-all flex items-center gap-2">
                    <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                    <span>Report Exception</span>
                </button>
            </div>
        @endif
    </div>

    <!-- Alert Banner for Delayed Shipments -->
    @if($shipment->is_delayed)
        <div class="p-4 rounded-xl bg-amber-50 border border-amber-300 text-amber-900 flex items-start gap-3 shadow-xs">
            <svg class="w-5 h-5 flex-shrink-0 text-amber-700 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <div class="text-xs">
                <span class="font-bold uppercase tracking-wider">Delay Flagged (Severity: {{ $shipment->delay_severity }}):</span>
                This consignment is currently delayed by <span class="font-bold underline">{{ $shipment->delay_hours }} hours</span> beyond standard SLA under {{ $shipment->scenario->name }}.
                Current adjusted ETA is <span class="font-bold font-mono">{{ $shipment->current_eta->format('d M Y H:i') }}</span>.
            </div>
        </div>
    @endif

    <!-- Main Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- 2 Columns: Main Details, Manifest & Tracking Events -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Route Card -->
            <div class="ct-card bg-white p-6 border border-[#CBD5E1]">
                <div class="flex items-center justify-between pb-4 border-b border-[#CBD5E1]/60 mb-5">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#475569]">Trade Lane & Route</span>
                        <h3 class="text-base font-bold text-[#0F172A]">{{ $shipment->origin->city }} &rarr; {{ $shipment->destination->city }}</h3>
                    </div>
                    <span class="px-2.5 py-1 rounded text-xs font-bold uppercase bg-[#F8FAFC] text-[#0F172A] border border-[#CBD5E1]">
                        {{ $shipment->scenario->route_code }}
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 text-xs">
                    <div class="p-4 rounded-xl bg-[#F1F5F9] border border-[#CBD5E1]/70">
                        <div class="text-[10px] uppercase font-bold text-[#475569] mb-1">Origin Port</div>
                        <div class="text-sm font-bold text-[#0F172A]">{{ $shipment->origin->name }}</div>
                        <div class="text-[#475569] text-[11px]">{{ $shipment->origin->city }}, {{ $shipment->origin->country_name }} ({{ $shipment->origin->code }})</div>
                        <div class="mt-3 pt-3 border-t border-[#CBD5E1]/50 text-[11px] space-y-1">
                            <div><span class="text-[#475569]">Expected Dep:</span> <span class="font-mono font-medium text-[#0F172A]">{{ $shipment->expected_departure->format('d M Y H:i') }}</span></div>
                            <div><span class="text-[#475569]">Actual Dep:</span> <span class="font-mono font-medium text-[#0F172A]">{{ $shipment->actual_departure ? $shipment->actual_departure->format('d M Y H:i') : 'Pending departure' }}</span></div>
                        </div>
                    </div>

                    <div class="p-4 rounded-xl bg-[#F1F5F9] border border-[#CBD5E1]/70">
                        <div class="text-[10px] uppercase font-bold text-[#475569] mb-1">Destination Port</div>
                        <div class="text-sm font-bold text-[#0F172A]">{{ $shipment->destination->name }}</div>
                        <div class="text-[#475569] text-[11px]">{{ $shipment->destination->city }}, {{ $shipment->destination->country_name }} ({{ $shipment->destination->code }})</div>
                        <div class="mt-3 pt-3 border-t border-[#CBD5E1]/50 text-[11px] space-y-1">
                            <div><span class="text-[#475569]">Expected Arr:</span> <span class="font-mono font-medium text-[#0F172A]">{{ $shipment->expected_arrival->format('d M Y H:i') }}</span></div>
                            <div><span class="text-[#475569]">Current ETA:</span> <span class="font-mono font-bold text-amber-800">{{ $shipment->current_eta ? $shipment->current_eta->format('d M Y H:i') : '-' }}</span></div>
                        </div>
                    </div>
                </div>

                @if($shipment->notes)
                    <div class="mt-4 p-3 rounded-xl bg-[#F8FAFC]/60 border border-[#CBD5E1]/50 text-xs text-[#475569]">
                        <span class="font-bold text-[#0F172A]">Handling Instructions / Notes:</span> {{ $shipment->notes }}
                    </div>
                @endif
            </div>

            <!-- Packing Manifest Items -->
            <div class="ct-card bg-white p-6 border border-[#CBD5E1]">
                <h3 class="text-sm font-bold text-[#0F172A] uppercase tracking-wide mb-3 flex items-center justify-between">
                    <span>Cargo Manifest Items ({{ $shipment->items->count() }})</span>
                    <span class="text-xs font-normal text-[#475569] font-mono">Weight: {{ number_format($shipment->total_weight_kg) }} kg &bull; Volume: {{ $shipment->total_volume_cbm }} CBM</span>
                </h3>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="border-b border-[#CBD5E1] bg-[#F1F5F9] text-[#475569] text-[10px] uppercase font-bold">
                                <th class="py-2.5 px-3">Item Description</th>
                                <th class="py-2.5 px-3">Quantity</th>
                                <th class="py-2.5 px-3">HS Code</th>
                                <th class="py-2.5 px-3 text-right">Weight (kg)</th>
                                <th class="py-2.5 px-3 text-right">Volume (CBM)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#CBD5E1]/40">
                            @forelse($shipment->items as $item)
                                <tr>
                                    <td class="py-2.5 px-3 font-medium text-[#0F172A]">{{ $item->item_description }}</td>
                                    <td class="py-2.5 px-3 font-mono">{{ $item->quantity }} units</td>
                                    <td class="py-2.5 px-3 font-mono text-[#475569]">{{ $item->hs_code ?? '-' }}</td>
                                    <td class="py-2.5 px-3 text-right font-mono">{{ number_format($item->weight_kg, 1) }}</td>
                                    <td class="py-2.5 px-3 text-right font-mono">{{ number_format($item->volume_cbm, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-4 text-center text-[#475569]">No granular items listed. Bulk cargo manifest applies.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Tracking History Stepper / Event Logs -->
            <div class="ct-card bg-white p-6 border border-[#CBD5E1]">
                <h3 class="text-sm font-bold text-[#0F172A] uppercase tracking-wide mb-4">
                    Tracking Milestones & Event Log ({{ $shipment->trackingEvents->count() }})
                </h3>

                <div class="relative pl-6 space-y-6 before:absolute before:left-2 before:top-2 before:bottom-2 before:w-0.5 before:bg-[#CBD5E1]">
                    @forelse($shipment->trackingEvents->sortByDesc('event_time') as $event)
                        <div class="relative group">
                            <!-- Bullet Marker -->
                            <div class="absolute -left-6 top-1 w-4 h-4 rounded-full border-2 border-white bg-[#0F172A] shadow-xs flex items-center justify-center">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#0284C7]"></span>
                            </div>

                            <div class="p-4 rounded-xl bg-[#F1F5F9] border border-[#CBD5E1]/60 space-y-1">
                                <div class="flex items-center justify-between text-xs">
                                    <span class="font-bold text-[#0F172A] uppercase tracking-wider text-[11px]">{{ $event->event_type }}</span>
                                    <span class="font-mono text-[#475569] text-[11px]">{{ $event->event_time->format('d M Y H:i:s') }}</span>
                                </div>
                                <div class="text-xs font-semibold text-[#0284C7] flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    </svg>
                                    <span>{{ $event->location_name }}</span>
                                </div>
                                <p class="text-xs text-[#0F172A] pt-1">{{ $event->description }}</p>
                                <div class="text-[10px] text-[#475569]/80 pt-1 border-t border-[#CBD5E1]/40 flex items-center justify-between">
                                    <span>Logged by: {{ $event->createdBy->name ?? 'System Automated' }}</span>
                                    <span class="uppercase font-mono">{{ $event->source }}</span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-[#475569]">No tracking events recorded yet.</p>
                    @endforelse
                </div>
            </div>

            <!-- Exceptions & Incidents -->
            <div class="ct-card bg-white p-6 border border-[#CBD5E1]">
                <h3 class="text-sm font-bold text-[#0F172A] uppercase tracking-wide mb-3">
                    Exceptions & Disruptions ({{ $shipment->exceptions->count() }})
                </h3>

                <div class="space-y-3">
                    @forelse($shipment->exceptions as $exc)
                        <div class="p-4 rounded-xl border @if($exc->status === 'RESOLVED') bg-emerald-50/50 border-emerald-200 @else bg-rose-50/50 border-rose-200 @endif space-y-2">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase
                                        @if($exc->severity === 'HIGH') bg-rose-200 text-rose-900
                                        @elseif($exc->severity === 'MEDIUM') bg-amber-200 text-amber-900
                                        @else bg-yellow-100 text-yellow-900 @endif">
                                        {{ $exc->severity }} SEVERITY
                                    </span>
                                    <span class="font-bold text-xs text-[#0F172A]">{{ $exc->exception_type }}</span>
                                </div>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase
                                    @if($exc->status === 'RESOLVED') bg-emerald-100 text-emerald-800 border border-emerald-300
                                    @else bg-rose-100 text-rose-800 border border-rose-300 @endif">
                                    {{ $exc->status }}
                                </span>
                            </div>

                            <p class="text-xs text-[#0F172A]"><span class="font-semibold text-[#475569]">Root Cause:</span> {{ $exc->root_cause }}</p>

                            @if($exc->resolution_notes)
                                <div class="text-xs p-2 rounded bg-white/70 border border-[#CBD5E1]/50 text-emerald-900">
                                    <span class="font-bold">Resolution:</span> {{ $exc->resolution_notes }}
                                    <span class="block text-[10px] text-[#475569] mt-0.5">Resolved on {{ $exc->resolved_at->format('d M Y H:i') }} by {{ $exc->resolvedBy->name ?? 'Ops' }}</span>
                                </div>
                            @elseif(auth()->user()->isAdmin() || auth()->user()->isOperator())
                                <form method="POST" action="{{ route('exceptions.resolve', $exc) }}" class="pt-2 flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <input type="text" name="resolution_notes" required placeholder="Enter resolution notes..."
                                        data-ai-resolution-target
                                        class="flex-1 px-3 py-1.5 rounded-lg text-xs bg-white border border-[#CBD5E1] text-[#0F172A] focus:outline-none focus:ring-1 focus:ring-emerald-500">
                                    <button type="submit"
                                        class="px-3 py-1.5 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold transition-all">
                                        Resolve
                                    </button>
                                </form>
                            @endif
                        </div>
                    @empty
                        <p class="text-xs text-[#475569]">No operational exceptions reported on this cargo journey.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- 1 Column: Metadata & Scenario Governance Info -->
        <div class="space-y-6">
            <!-- Gemini AI Copilot Card -->
            <div class="ct-card bg-white p-5 border border-[#CBD5E1] space-y-4" id="geminiCopilotCard">
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <span class="text-[10px] font-bold text-[#0284C7] uppercase tracking-wider">Gemini 4 Hydrogen &bull; AI Copilot</span>
                        <h4 class="text-sm font-bold text-[#0F172A]">Shipment Risk & SLA Copilot</h4>
                    </div>
                    <span id="geminiRiskBadge" class="hidden px-2 py-0.5 rounded text-[10px] font-bold uppercase"></span>
                </div>

                <p class="text-xs text-[#475569]">
                    Analyze tracking milestones, corridor SLA adherence, and open exceptions, or draft a consignee status update.
                </p>

                <button type="button" id="geminiAnalyzeBtn"
                    class="w-full py-2 px-4 rounded-xl bg-[#0F172A] hover:bg-[#020617] text-white text-xs font-bold shadow-xs transition-all flex items-center justify-center gap-2 disabled:opacity-60 disabled:cursor-not-allowed">
                    <svg class="w-4 h-4 text-[#14B8A6]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                    <span id="geminiAnalyzeBtnText">Analyze Shipment with Gemini</span>
                </button>

                <div id="geminiErrorBox" class="hidden p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs"></div>

                <div id="geminiResultsBox" class="hidden space-y-3 pt-2 border-t border-[#CBD5E1]/60 text-xs">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#475569] block mb-1">Executive Summary</span>
                        <p id="geminiExecutiveSummary" class="text-[#0F172A] leading-relaxed"></p>
                    </div>

                    <div class="p-3 rounded-xl bg-[#F1F5F9] border border-[#CBD5E1]/60">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#475569] block mb-1">SLA Assessment</span>
                        <p id="geminiSlaAssessment" class="text-[#0F172A]"></p>
                    </div>

                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-[#475569] block mb-1">Recommended Actions</span>
                        <ul id="geminiActionsList" class="space-y-1.5 list-disc pl-4 text-[#0F172A]"></ul>
                    </div>

                    <div class="p-3 rounded-xl bg-emerald-50/60 border border-emerald-200 space-y-2">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-900">Draft Customer Update</span>
                            <button type="button" id="geminiCopyDraftBtn"
                                class="px-2 py-0.5 rounded bg-white border border-emerald-300 text-emerald-800 text-[10px] font-bold hover:bg-emerald-100 transition-colors">
                                Copy
                            </button>
                        </div>
                        <p id="geminiCustomerDraft" class="text-emerald-950 leading-relaxed"></p>
                    </div>

                    <div id="geminiResolutionWrapper" class="hidden p-3 rounded-xl bg-amber-50/70 border border-amber-200 space-y-2">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-amber-900">Suggested Resolution Note</span>
                            @if(auth()->user()->isAdmin() || auth()->user()->isOperator())
                                <button type="button" id="geminiApplyResolutionBtn"
                                    class="px-2 py-0.5 rounded bg-white border border-amber-300 text-amber-900 text-[10px] font-bold hover:bg-amber-100 transition-colors">
                                    Fill Open Exception
                                </button>
                            @endif
                        </div>
                        <p id="geminiResolutionNote" class="text-amber-950"></p>
                    </div>
                </div>

                <!-- Stateful Follow-up Question (uses Gemini previous_interaction_id) -->
                <form id="geminiFollowUpForm" class="pt-3 border-t border-[#CBD5E1]/60 space-y-2">
                    <label for="geminiQuestionInput" class="block text-[10px] font-bold uppercase tracking-wider text-[#475569]">
                        Ask Follow-Up Question
                    </label>
                    <div class="flex items-center gap-2">
                        <input id="geminiQuestionInput" type="text" minlength="3" maxlength="1000" required
                            placeholder="e.g. What customs docs should we verify?"
                            class="flex-1 px-3 py-1.5 rounded-lg text-xs bg-[#F1F5F9] border border-[#CBD5E1] text-[#0F172A] focus:outline-none focus:ring-1 focus:ring-[#0284C7]">
                        <button type="submit" id="geminiFollowUpBtn"
                            class="px-3 py-1.5 rounded-lg bg-[#0284C7] hover:bg-[#0369A1] text-white text-xs font-bold transition-colors disabled:opacity-60">
                            Ask
                        </button>
                    </div>
                    <div id="geminiFollowUpAnswerBox" class="hidden p-3 rounded-xl bg-[#F8FAFC] border border-[#CBD5E1] text-xs text-[#0F172A] whitespace-pre-line leading-relaxed"></div>
                </form>
            </div>

            <!-- Scenario Governance Card -->
            <div class="ct-card bg-white p-5 border border-[#CBD5E1] space-y-3">
                <span class="text-[10px] font-bold text-[#475569] uppercase tracking-wider">Corridor SLA & Policy</span>
                <h4 class="text-sm font-bold text-[#0F172A]">{{ $shipment->scenario->name }}</h4>
                <p class="text-xs text-[#475569]">{{ $shipment->scenario->route_description }}</p>

                <div class="pt-3 border-t border-[#CBD5E1]/60 space-y-2 text-xs">
                    <div class="flex items-center justify-between">
                        <span class="text-[#475569]">Delay SLA Limit:</span>
                        <span class="font-bold font-mono text-[#0F172A]">{{ $shipment->scenario->delay_threshold_hours }} hours</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-[#475569]">Primary Exception:</span>
                        <span class="font-semibold text-rose-800">{{ $shipment->scenario->primary_exception }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-[#475569]">Target KPI:</span>
                        <span class="font-semibold text-[#0284C7]">{{ $shipment->scenario->target_kpi }}</span>
                    </div>
                </div>
            </div>

            <!-- Carrier Info Card -->
            <div class="ct-card bg-white p-5 border border-[#CBD5E1] space-y-3">
                <span class="text-[10px] font-bold text-[#475569] uppercase tracking-wider">Assigned Freight Carrier</span>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-[#F1F5F9] border border-[#CBD5E1] flex items-center justify-center font-bold text-xs text-[#0F172A]">
                        {{ substr($shipment->carrier->code, 0, 4) }}
                    </div>
                    <div>
                        <h4 class="text-xs font-bold text-[#0F172A]">{{ $shipment->carrier->name }}</h4>
                        <span class="text-[11px] text-[#475569] uppercase font-mono">{{ $shipment->carrier->mode }} Freight</span>
                    </div>
                </div>

                <div class="pt-3 border-t border-[#CBD5E1]/60 space-y-1.5 text-xs">
                    <div><span class="text-[#475569]">Email:</span> <a href="mailto:{{ $shipment->carrier->contact_email }}" class="text-[#0F172A] hover:underline">{{ $shipment->carrier->contact_email }}</a></div>
                    <div><span class="text-[#475569]">Support:</span> <span class="text-[#0F172A]">{{ $shipment->carrier->contact_phone }}</span></div>
                    @if($shipment->carrier->tracking_url_template)
                        <div class="pt-2">
                            <a href="{{ str_replace('{tracking_number}', $shipment->shipment_number, $shipment->carrier->tracking_url_template) }}" target="_blank"
                                class="inline-flex items-center gap-1.5 text-xs font-bold text-[#0284C7] hover:underline">
                                <span>Track on Carrier Website</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                </svg>
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Customer Shipper Card -->
            <div class="ct-card bg-white p-5 border border-[#CBD5E1] space-y-3">
                <span class="text-[10px] font-bold text-[#475569] uppercase tracking-wider">Consignee / Shipper</span>
                <div class="text-xs font-bold text-[#0F172A]">{{ $shipment->customer->company_name ?? $shipment->customer->name }}</div>
                <div class="text-[11px] text-[#475569]">{{ $shipment->customer->email }}</div>
                <div class="text-[11px] text-[#475569]">{{ $shipment->customer->phone }}</div>
            </div>
        </div>
    </div>
</div>

<!-- MODAL 1: STATUS TRANSITION -->
@if(auth()->user()->isAdmin() || auth()->user()->isOperator())
    <div id="transitionModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-xs p-4 hidden">
        <div class="ct-card bg-white max-w-lg w-full p-6 border border-[#CBD5E1] shadow-xl space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-[#CBD5E1]">
                <h3 class="text-sm font-bold text-[#0F172A]">Transition Status & Log Checkpoint</h3>
                <button type="button" onclick="document.getElementById('transitionModal').classList.add('hidden')" class="text-[#475569] hover:text-[#0F172A] text-lg font-bold">&times;</button>
            </div>

            <form method="POST" action="{{ route('shipments.transition', $shipment) }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-[#475569] uppercase tracking-wider mb-1">Target Lifecycle Status *</label>
                    <select name="status" required class="w-full px-3 py-2 rounded-xl text-xs bg-[#F1F5F9] border border-[#CBD5E1] text-[#0F172A] font-bold focus:outline-none focus:ring-1 focus:ring-[#0284C7]">
                        @foreach($allowedTransitions as $status)
                            <option value="{{ $status }}">{{ $status }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#475569] uppercase tracking-wider mb-1">Event Type *</label>
                    <input type="text" name="event_type" required value="CHECKPOINT_PASSED"
                        class="w-full px-3 py-2 rounded-xl text-xs bg-[#F1F5F9] border border-[#CBD5E1] text-[#0F172A] focus:outline-none focus:ring-1 focus:ring-[#0284C7]">
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#475569] uppercase tracking-wider mb-1">Checkpoint Location Name *</label>
                    <input type="text" name="location_name" required value="{{ $shipment->origin->city }} Terminal"
                        class="w-full px-3 py-2 rounded-xl text-xs bg-[#F1F5F9] border border-[#CBD5E1] text-[#0F172A] focus:outline-none focus:ring-1 focus:ring-[#0284C7]">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold text-[#475569] uppercase tracking-wider mb-1">Latitude (opt)</label>
                        <input type="number" step="0.000001" name="latitude" value="{{ $shipment->origin->latitude }}"
                            class="w-full px-3 py-2 rounded-xl text-xs bg-[#F1F5F9] border border-[#CBD5E1] text-[#0F172A] focus:outline-none focus:ring-1 focus:ring-[#0284C7]">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-[#475569] uppercase tracking-wider mb-1">Longitude (opt)</label>
                        <input type="number" step="0.000001" name="longitude" value="{{ $shipment->origin->longitude }}"
                            class="w-full px-3 py-2 rounded-xl text-xs bg-[#F1F5F9] border border-[#CBD5E1] text-[#0F172A] focus:outline-none focus:ring-1 focus:ring-[#0284C7]">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#475569] uppercase tracking-wider mb-1">Milestone Description</label>
                    <textarea name="description" rows="2" placeholder="e.g. Container cleared customs and onboard vessel."
                        class="w-full px-3 py-2 rounded-xl text-xs bg-[#F1F5F9] border border-[#CBD5E1] text-[#0F172A] focus:outline-none focus:ring-1 focus:ring-[#0284C7]"></textarea>
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" onclick="document.getElementById('transitionModal').classList.add('hidden')"
                        class="px-4 py-2 rounded-xl border border-[#CBD5E1] text-xs font-bold text-[#475569] hover:bg-[#F8FAFC]">
                        Cancel
                    </button>
                    <button type="submit"
                        class="px-5 py-2 rounded-xl bg-[#0F172A] hover:bg-[#020617] text-white text-xs font-bold shadow-xs">
                        Commit Transition
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 2: REPORT EXCEPTION -->
    <div id="exceptionModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-xs p-4 hidden">
        <div class="ct-card bg-white max-w-lg w-full p-6 border border-[#CBD5E1] shadow-xl space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-[#CBD5E1]">
                <h3 class="text-sm font-bold text-rose-900">Report Operational Exception</h3>
                <button type="button" onclick="document.getElementById('exceptionModal').classList.add('hidden')" class="text-[#475569] hover:text-[#0F172A] text-lg font-bold">&times;</button>
            </div>

            <form method="POST" action="{{ route('exceptions.store') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="shipment_id" value="{{ $shipment->id }}">

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-[#475569] uppercase tracking-wider mb-1">Exception Type *</label>
                        <select name="exception_type" required class="w-full px-3 py-2 rounded-xl text-xs bg-[#F1F5F9] border border-[#CBD5E1] text-[#0F172A] focus:outline-none focus:ring-1 focus:ring-rose-500">
                            <option value="CUSTOMS_HOLD">CUSTOMS_HOLD</option>
                            <option value="WEATHER_DELAY">WEATHER_DELAY</option>
                            <option value="PORT_CONGESTION">PORT_CONGESTION</option>
                            <option value="DAMAGED">DAMAGED</option>
                            <option value="MISROUTED">MISROUTED</option>
                            <option value="DOCUMENTATION_ISSUE">DOCUMENTATION_ISSUE</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#475569] uppercase tracking-wider mb-1">Severity *</label>
                        <select name="severity" required class="w-full px-3 py-2 rounded-xl text-xs bg-[#F1F5F9] border border-[#CBD5E1] text-[#0F172A] focus:outline-none focus:ring-1 focus:ring-rose-500">
                            <option value="LOW">LOW</option>
                            <option value="MEDIUM" selected>MEDIUM</option>
                            <option value="HIGH">HIGH</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-[#475569] uppercase tracking-wider mb-1">Added Delay (hours)</label>
                        <input type="number" name="delay_hours" value="12" min="0"
                            class="w-full px-3 py-2 rounded-xl text-xs bg-[#F1F5F9] border border-[#CBD5E1] text-[#0F172A] focus:outline-none focus:ring-1 focus:ring-rose-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#475569] uppercase tracking-wider mb-1">Location Name</label>
                        <input type="text" name="location_name" value="{{ $shipment->origin->city }} Port"
                            class="w-full px-3 py-2 rounded-xl text-xs bg-[#F1F5F9] border border-[#CBD5E1] text-[#0F172A] focus:outline-none focus:ring-1 focus:ring-rose-500">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#475569] uppercase tracking-wider mb-1">Root Cause Description *</label>
                    <textarea name="root_cause" rows="3" required placeholder="Describe the operational disruption or issue details..."
                        class="w-full px-3 py-2 rounded-xl text-xs bg-[#F1F5F9] border border-[#CBD5E1] text-[#0F172A] focus:outline-none focus:ring-1 focus:ring-rose-500"></textarea>
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" onclick="document.getElementById('exceptionModal').classList.add('hidden')"
                        class="px-4 py-2 rounded-xl border border-[#CBD5E1] text-xs font-bold text-[#475569] hover:bg-[#F8FAFC]">
                        Cancel
                    </button>
                    <button type="submit"
                        class="px-5 py-2 rounded-xl bg-rose-700 hover:bg-rose-800 text-white text-xs font-bold shadow-xs">
                        Report Exception
                    </button>
                </div>
            </form>
        </div>
    </div>
@endif

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        const briefingUrl = @json(route('shipments.ai-briefing', $shipment));
        const followUpUrl = @json(route('shipments.ai-follow-up', $shipment));

        const analyzeBtn = document.getElementById('geminiAnalyzeBtn');
        const analyzeBtnText = document.getElementById('geminiAnalyzeBtnText');
        const errorBox = document.getElementById('geminiErrorBox');
        const resultsBox = document.getElementById('geminiResultsBox');
        const riskBadge = document.getElementById('geminiRiskBadge');
        const summaryEl = document.getElementById('geminiExecutiveSummary');
        const slaEl = document.getElementById('geminiSlaAssessment');
        const actionsList = document.getElementById('geminiActionsList');
        const draftEl = document.getElementById('geminiCustomerDraft');
        const copyDraftBtn = document.getElementById('geminiCopyDraftBtn');
        const resolutionWrapper = document.getElementById('geminiResolutionWrapper');
        const resolutionNoteEl = document.getElementById('geminiResolutionNote');
        const applyResolutionBtn = document.getElementById('geminiApplyResolutionBtn');

        const followUpForm = document.getElementById('geminiFollowUpForm');
        const questionInput = document.getElementById('geminiQuestionInput');
        const followUpBtn = document.getElementById('geminiFollowUpBtn');
        const followUpAnswerBox = document.getElementById('geminiFollowUpAnswerBox');

        let lastInteractionId = null;

        const riskStyles = {
            LOW: 'bg-emerald-100 text-emerald-800 border border-emerald-300',
            MEDIUM: 'bg-amber-100 text-amber-800 border border-amber-300',
            HIGH: 'bg-orange-100 text-orange-800 border border-orange-300',
            CRITICAL: 'bg-rose-100 text-rose-800 border border-rose-300',
        };

        const showError = (message) => {
            errorBox.textContent = message;
            errorBox.classList.remove('hidden');
        };

        const clearError = () => {
            errorBox.textContent = '';
            errorBox.classList.add('hidden');
        };

        analyzeBtn?.addEventListener('click', async () => {
            clearError();
            analyzeBtn.disabled = true;
            analyzeBtnText.textContent = 'Analyzing with Gemini...';

            try {
                const res = await fetch(briefingUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({}),
                });

                const json = await res.json();
                if (!res.ok) {
                    showError(json.message || 'Unable to generate Gemini AI briefing.');
                    return;
                }

                const payload = json.data || {};
                const analysis = payload.analysis || {};
                lastInteractionId = payload.interaction_id || null;

                const risk = analysis.risk_level || 'MEDIUM';
                riskBadge.textContent = `${risk} RISK`;
                riskBadge.className = `px-2 py-0.5 rounded text-[10px] font-bold uppercase ${riskStyles[risk] || riskStyles.MEDIUM}`;
                riskBadge.classList.remove('hidden');

                summaryEl.textContent = analysis.executive_summary || '';
                slaEl.textContent = analysis.sla_assessment || '';
                draftEl.textContent = analysis.draft_customer_update || '';

                actionsList.innerHTML = '';
                (analysis.recommended_actions || []).forEach((action) => {
                    const li = document.createElement('li');
                    li.textContent = action;
                    actionsList.appendChild(li);
                });

                if (analysis.suggested_resolution_note) {
                    resolutionNoteEl.textContent = analysis.suggested_resolution_note;
                    resolutionWrapper.classList.remove('hidden');
                } else {
                    resolutionWrapper.classList.add('hidden');
                }

                resultsBox.classList.remove('hidden');
                analyzeBtnText.textContent = 'Refresh AI Briefing';
            } catch (err) {
                showError('Network error while contacting Gemini AI Copilot.');
            } finally {
                analyzeBtn.disabled = false;
            }
        });

        copyDraftBtn?.addEventListener('click', async () => {
            if (!draftEl.textContent) {
                return;
            }
            try {
                await navigator.clipboard.writeText(draftEl.textContent);
                copyDraftBtn.textContent = 'Copied';
                setTimeout(() => {
                    copyDraftBtn.textContent = 'Copy';
                }, 1500);
            } catch (_) {
                copyDraftBtn.textContent = 'Select manually';
            }
        });

        applyResolutionBtn?.addEventListener('click', () => {
            const targetInput = document.querySelector('[data-ai-resolution-target]');
            if (targetInput && resolutionNoteEl.textContent) {
                targetInput.value = resolutionNoteEl.textContent;
                targetInput.focus();
                targetInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        });

        followUpForm?.addEventListener('submit', async (event) => {
            event.preventDefault();
            const question = questionInput.value.trim();
            if (question.length < 3) {
                return;
            }

            clearError();
            followUpBtn.disabled = true;
            followUpBtn.textContent = '...';

            try {
                const res = await fetch(followUpUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({
                        question,
                        previous_interaction_id: lastInteractionId,
                    }),
                });

                const json = await res.json();
                if (!res.ok) {
                    showError(json.message || 'Unable to answer follow-up question.');
                    return;
                }

                const payload = json.data || {};
                if (payload.interaction_id) {
                    lastInteractionId = payload.interaction_id;
                }

                followUpAnswerBox.textContent = payload.answer || '';
                followUpAnswerBox.classList.remove('hidden');
                questionInput.value = '';
            } catch (err) {
                showError('Network error while contacting Gemini AI Copilot.');
            } finally {
                followUpBtn.disabled = false;
                followUpBtn.textContent = 'Ask';
            }
        });
    });
</script>
@endpush
@endsection
