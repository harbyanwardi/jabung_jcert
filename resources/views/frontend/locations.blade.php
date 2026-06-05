@extends('layouts.app')

@section('title', __('menu.locations') . ' - J-Cert Indonesia')

@section('content')
<div class="locations-container py-5">
    <div class="container">
        <!-- Header Section -->
        <div class="page-header mb-5">
            <h1 class="page-title mb-3">{{ __('menu.locations') }}</h1>
            <p class="lead text-muted">{{ __('locations.page_description') }}</p>
        </div>

        <!-- Locations Grid -->
        <div class="locations-grid">
            @forelse($locations as $location)
            <div class="location-card" id="location-{{ $location->id }}">
                <!-- Location Header -->
                <div class="location-header">
                    <h3 class="location-name">{{ $location->location_name }}</h3>
                    <p class="location-city">
                        <i class="fas fa-map-marker-alt"></i>
                        {{ $location->city }}@if($location->province), {{ $location->province }}@endif
                    </p>
                </div>

                <!-- Location Details -->
                <div class="location-body">
                    <!-- Contact Information -->
                    <div class="info-section">
                        <h6 class="info-title">
                            <i class="fas fa-user-tie"></i>
                            {{ __('locations.contact_person') }}
                        </h6>
                        <p class="info-content">
                            <strong>{{ $location->contact_person ?? '—' }}</strong><br>
                            @if($location->phone_number)
                            <a href="tel:{{ str_replace(' ', '', $location->phone_number) }}" class="phone-link">
                                <i class="fas fa-phone"></i> {{ $location->phone_number }}
                            </a>
                            @endif
                            @if($location->email)
                            <br>
                            <a href="mailto:{{ $location->email }}" class="email-link">
                                <i class="fas fa-envelope"></i> {{ $location->email }}
                            </a>
                            @endif
                        </p>
                    </div>

                    <!-- Address Information -->
                    <div class="info-section">
                        <h6 class="info-title">
                            <i class="fas fa-location-dot"></i>
                            {{ __('locations.address') }}
                        </h6>
                        <p class="info-content">
                            {{ $location->address }}
                            @if($location->zip_code)
                            <br><small class="text-muted">{{ $location->zip_code }}</small>
                            @endif
                        </p>
                        @if($location->map_url)
                        <a href="{{ $location->map_url }}" target="_blank" class="btn btn-sm btn-outline-primary mt-2">
                            <i class="fas fa-map"></i> {{ __('locations.open_map') }}
                        </a>
                        @endif
                    </div>

                    <!-- Rooms Information -->
                    @if($location->rooms->count() > 0)
                    <div class="info-section rooms-section">
                        <h6 class="info-title">
                            <i class="fas fa-door-open"></i>
                            {{ __('locations.rooms') }}
                        </h6>
                        <div class="rooms-list">
                            @foreach($location->rooms as $room)
                            <div class="room-item">
                                <div class="room-name">
                                    <strong>{{ $room->room_name }}</strong>
                                </div>
                                <div class="room-capacity">
                                    <span class="badge bg-info">
                                        <i class="fas fa-users"></i>
                                        {{ __('locations.max_participants') }}: {{ $room->max_participants }}
                                    </span>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- Additional Description -->
                    @if($location->description)
                    <div class="info-section">
                        <p class="description-text">{{ $location->description }}</p>
                    </div>
                    @endif
                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="alert alert-info text-center py-5" role="alert">
                    <i class="fas fa-info-circle"></i>
                    <p class="mb-0">{{ __('locations.no_locations') }}</p>
                </div>
            </div>
            @endforelse
        </div>

        <!-- Map Section (if coordinates are available) -->
        @if($locations->where('latitude', '!=', null)->where('longitude', '!=', null)->count() > 0)
        <div class="map-section mt-5">
            <h3 class="mb-4">{{ __('locations.locations_map') }}</h3>
            <div id="map" class="location-map"></div>
        </div>
        @endif

        <!-- Info Banner -->
        <div class="alert alert-warning mt-5" role="alert">
            <strong>{{ __('locations.important_note') }}:</strong>
            <p class="mb-0 mt-2">{{ __('locations.contact_for_confirmation') }}</p>
        </div>
    </div>
</div>

<style>
.locations-container {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
}

.page-header {
    text-align: center;
    padding: 20px 0;
}

.page-title {
    font-size: 2.5rem;
    color: #333;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.page-header .lead {
    font-size: 1.1rem;
}

.locations-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(400px, 1fr));
    gap: 25px;
    margin-bottom: 40px;
}

.location-card {
    background: white;
    border-radius: 12px;
    box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
    overflow: hidden;
    transition: all 0.3s ease;
    border-left: 5px solid #5bbdd6;
}

.location-card:hover {
    box-shadow: 0 8px 24px rgba(91, 189, 214, 0.2);
    transform: translateY(-4px);
}

.location-header {
    background: linear-gradient(135deg, #5bbdd6 0%, #7ecfe0 100%);
    color: white;
    padding: 20px;
    border-bottom: 3px solid #2d9ab5;
}

.location-name {
    margin: 0;
    font-size: 1.4rem;
    font-weight: 700;
}

.location-city {
    margin: 8px 0 0 0;
    font-size: 0.95rem;
    opacity: 0.95;
}

.location-body {
    padding: 20px;
}

.info-section {
    margin-bottom: 18px;
    padding-bottom: 18px;
    border-bottom: 1px solid #eee;
}

.info-section:last-of-type {
    margin-bottom: 0;
    padding-bottom: 0;
    border-bottom: none;
}

.info-title {
    font-size: 0.95rem;
    font-weight: 600;
    color: #5bbdd6;
    margin-bottom: 10px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.info-title i {
    margin-right: 8px;
}

.info-content {
    margin: 0;
    font-size: 0.95rem;
    line-height: 1.6;
    color: #555;
}

.phone-link,
.email-link {
    color: #5bbdd6;
    text-decoration: none;
    font-weight: 500;
    transition: color 0.2s ease;
}

.phone-link:hover,
.email-link:hover {
    color: #2d9ab5;
    text-decoration: underline;
}

.rooms-section .rooms-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.room-item {
    background: #f8f9fa;
    padding: 12px;
    border-radius: 6px;
    border-left: 3px solid #5bbdd6;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.room-name {
    flex: 1;
    font-size: 0.9rem;
}

.room-capacity {
    white-space: nowrap;
    margin-left: 10px;
}

.room-capacity .badge {
    font-size: 0.8rem;
    padding: 5px 10px;
}

.description-text {
    margin: 0;
    font-size: 0.9rem;
    color: #666;
    font-style: italic;
}

.location-map {
    width: 100%;
    height: 500px;
    border-radius: 12px;
    border: 2px solid #ddd;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.map-section {
    background: white;
    padding: 30px;
    border-radius: 12px;
}

.map-section h3 {
    color: #333;
    font-weight: 700;
    margin-bottom: 20px;
}

/* Responsive */
@media (max-width: 992px) {
    .locations-grid {
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    }
}

@media (max-width: 768px) {
    .locations-grid {
        grid-template-columns: 1fr;
    }

    .page-title {
        font-size: 1.8rem;
    }

    .location-map {
        height: 350px;
    }

    .room-item {
        flex-direction: column;
        align-items: flex-start;
    }

    .room-capacity {
        margin-left: 0;
        margin-top: 8px;
    }
}
</style>

@if($locations->where('latitude', '!=', null)->where('longitude', '!=', null)->count() > 0)
<!-- Load Leaflet library for map -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize map
    const map = L.map('map').setView([-6.2088, 106.8456], 10); // Default to Jakarta
    
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors',
        maxZoom: 19
    }).addTo(map);

    // Add markers for each location
    const locations = {!! json_encode($locations->where('latitude', '!=', null)->where('longitude', '!=', null)->map(function($loc) {
        return [
            'name' => $loc->location_name,
            'city' => $loc->city,
            'lat' => (float)$loc->latitude,
            'lng' => (float)$loc->longitude,
            'address' => $loc->address,
            'contact' => $loc->contact_person
        ];
    })) !!};

    locations.forEach(function(location) {
        const marker = L.marker([location.lat, location.lng]).addTo(map);
        marker.bindPopup(`
            <div style="font-size: 0.9rem;">
                <strong>${location.name}</strong><br>
                <small>${location.city}</small><br>
                <small style="color: #666;">${location.address}</small>
            </div>
        `);
    });

    // Fit bounds to show all markers if more than one
    if (locations.length > 1) {
        const bounds = L.latLngBounds(locations.map(loc => [loc.lat, loc.lng]));
        map.fitBounds(bounds, { padding: [50, 50] });
    }
});
</script>
@endif

@endsection
