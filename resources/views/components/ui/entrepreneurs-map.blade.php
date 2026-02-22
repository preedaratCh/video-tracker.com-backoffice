@props(['entrepreneurs'])

@php
    $entrepreneursWithCoords = $entrepreneurs->filter(function($entrepreneur) {
        return $entrepreneur->latitude && $entrepreneur->longitude;
    });

    // เตรียมข้อมูลสำหรับ JavaScript
    $mapData = $entrepreneursWithCoords->map(function($entrepreneur) {
        return [
            'lat' => (float)$entrepreneur->latitude,
            'lng' => (float)$entrepreneur->longitude,
            'title' => $entrepreneur->getLocalizedOwnerName(),
            'company' => $entrepreneur->getLocalizedCompanyName() ?? '',
            'image' => $entrepreneur->image_cover_url ?: asset('images/no-image.png'),
            'type' => $entrepreneur->type,
            'typeLabel' => $entrepreneur->type == 'farmer' ? __('ui.farmer') : __('ui.entrepreneur'),
            'description' => strip_tags($entrepreneur->getLocalizedDescription() ?? ''),
            'address' => $entrepreneur->getLocalizedAddress() ?? '',
            'phone' => $entrepreneur->phone ?? '',
            'website' => $entrepreneur->website_url ?? '',
            'createdAt' => $entrepreneur->getLocalizedCreatedAt(),
            'url' => route('guest.entrepreneurs.show', $entrepreneur->id)
        ];
    })->values();
@endphp

@if ($entrepreneursWithCoords->isNotEmpty())
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-8">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl font-bold text-gray-800">แผนที่ผู้ประกอบการ</h2>
            <span class="bg-green-100 text-green-800 text-sm font-medium px-3 py-1 rounded-full">
                {{ $entrepreneursWithCoords->count() }} ตำแหน่ง
            </span>
        </div>
        <div class="w-full bg-gray-200 rounded-lg overflow-hidden" style="height: 500px;">
            <div id="entrepreneurs-map" class="w-full h-full"></div>
        </div>
    </div>

    @push('scripts')
    <script async defer src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google.maps_api_key') }}&loading=async&callback=initEntrepreneursMap"></script>
    <script>
        // ข้อมูลผู้ประกอบการ - เตรียมใน PHP แล้วส่งเป็น JSON
        const entrepreneursMapData = @json($mapData);

        window.initEntrepreneursMap = function() {
            const mapElement = document.getElementById("entrepreneurs-map");
            if (!mapElement || entrepreneursMapData.length === 0) return;
            
            // หาจุดกลาง
            const centerLat = entrepreneursMapData.reduce((sum, e) => sum + e.lat, 0) / entrepreneursMapData.length;
            const centerLng = entrepreneursMapData.reduce((sum, e) => sum + e.lng, 0) / entrepreneursMapData.length;
            
            // สร้างแผนที่
            const map = new google.maps.Map(mapElement, {
                zoom: 10,
                center: { lat: centerLat, lng: centerLng }
            });
            
            // ตัวแปรเก็บ info window ที่เปิดอยู่
            let currentInfoWindow = null;
            
            // สร้าง markers
            const markers = [];
            entrepreneursMapData.forEach(function(entrepreneur) {
                // สร้าง custom pin ด้วย canvas เพื่อเปลี่ยนสี
                const canvas = document.createElement('canvas');
                const ctx = canvas.getContext('2d');
                canvas.width = 48;
                canvas.height = 60;
                
                // กำหนดสีตาม type
                const pinColor = entrepreneur.type === 'farmer' ? '#10B981' : '#F97316'; // เขียว vs ส้ม
                const pinSize = entrepreneur.type === 'farmer' ? 40 : 44; // ขนาดต่างกัน
                
                // วาด pin รูปทรง (คล้ายรูปที่ให้มา)
                ctx.beginPath();
                ctx.fillStyle = pinColor;
                
                // วาดรูป pin
                const centerX = canvas.width / 2;
                const centerY = pinSize / 2;
                const radius = pinSize / 2 - 4;
                
                // วงกลมด้านบน
                ctx.arc(centerX, centerY, radius, 0, 2 * Math.PI);
                ctx.fill();
                
                // หางด้านล่าง
                ctx.beginPath();
                ctx.moveTo(centerX, centerY + radius - 5);
                ctx.lineTo(centerX - 8, canvas.height - 10);
                ctx.lineTo(centerX + 8, canvas.height - 10);
                ctx.closePath();
                ctx.fill();
                
                // จุดกลางสีขาว
                ctx.beginPath();
                ctx.fillStyle = '#ffffff';
                ctx.arc(centerX, centerY, radius - 8, 0, 2 * Math.PI);
                ctx.fill();
                
                // แปลง canvas เป็น data URL
                const pinIcon = canvas.toDataURL();
                
                const customIcon = {
                    url: pinIcon,
                    scaledSize: new google.maps.Size(pinSize, pinSize + 15),
                    anchor: new google.maps.Point(pinSize / 2, pinSize + 15)
                };
                
                const marker = new google.maps.Marker({
                    position: { lat: entrepreneur.lat, lng: entrepreneur.lng },
                    map: map,
                    title: entrepreneur.title,
                    icon: customIcon
                });
                
                // สร้าง info window
                const infoWindow = new google.maps.InfoWindow({
                    content: createInfoWindowContent(entrepreneur),
                    pixelOffset: new google.maps.Size(0, -15)
                });
                
                marker.addListener('click', function() {
                    // ปิด info window เก่าก่อน (ถ้ามี)
                    if (currentInfoWindow) {
                        currentInfoWindow.close();
                    }
                    
                    // เปิด info window ใหม่
                    infoWindow.open(map, marker);
                    
                    // อัปเดตตัวแปรให้ชี้ไปที่ info window ปัจจุบัน
                    currentInfoWindow = infoWindow;
                });
                
                markers.push(marker);
            });
            
            // ปรับแผนที่ให้แสดง markers ทั้งหมด
            if (markers.length > 1) {
                const bounds = new google.maps.LatLngBounds();
                markers.forEach(marker => bounds.extend(marker.getPosition()));
                map.fitBounds(bounds);
                
                // จำกัด zoom สูงสุด
                google.maps.event.addListener(map, 'bounds_changed', function() {
                    if (map.getZoom() > 15) map.setZoom(15);
                });
            }
        };

        // แยก function สร้าง HTML content
        function createInfoWindowContent(entrepreneur) {
            const parts = [];
            
            // เริ่มต้น container
            parts.push('<div style="font-family: Inter, -apple-system, BlinkMacSystemFont, Segoe UI, Roboto, sans-serif; padding: 0; margin: 0; max-width: 450px; border-radius: 16px; overflow: hidden; box-shadow: 0 8px 32px rgba(0,0,0,0.15);">');
            
            // Image cover section
            parts.push('<div style="width: 100%; height: 160px; background-image: url(' + entrepreneur.image + '); background-size: cover; background-position: center; position: relative;">');
            parts.push('<div style="position: absolute; inset: 0; background: linear-gradient(135deg, rgba(124, 183, 152, 0.8) 0%, rgba(90, 157, 122, 0.9) 100%);"></div>');
            
            // Type tag
            if (entrepreneur.type) {
                parts.push('<div style="position: absolute; top: 12px; left: 12px; background: #7cb798; color: white; padding: 6px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; box-shadow: 0 2px 8px rgba(0,0,0,0.2);">');
                parts.push('<i class="fa-solid fa-tag" style="margin-right: 4px;"></i>');
                parts.push(entrepreneur.typeLabel);
                parts.push('</div>');
            }
            
            // Created date
            parts.push('<div style="position: absolute; top: 12px; right: 12px; background: rgba(255,255,255,0.2); color: white; padding: 6px 10px; border-radius: 12px; font-size: 11px; font-weight: 500; backdrop-filter: blur(10px);">');
            parts.push('<i class="fa-solid fa-calendar-days" style="margin-right: 4px;"></i>');
            parts.push(entrepreneur.createdAt);
            parts.push('</div>');
            
            // Title section
            parts.push('<div style="position: absolute; bottom: 0; left: 0; right: 0; padding: 20px; color: white;">');
            if (entrepreneur.company) {
                parts.push('<h3 style="margin: 0 0 4px 0; font-size: 20px; font-weight: 700; line-height: 1.2; color: #7cb798; background: rgba(255,255,255,0.95); padding: 8px 12px; border-radius: 8px; display: inline-block;">');
                parts.push(entrepreneur.company);
                parts.push('</h3>');
            }
            if (entrepreneur.title) {
                parts.push('<p style="margin: 6px 0 0 0; color: rgba(255,255,255,0.95); font-size: 15px; font-weight: 500; text-shadow: 0 1px 2px rgba(0,0,0,0.3);">');
                parts.push('<i class="fa-solid fa-user" style="margin-right: 6px;"></i>');
                parts.push(entrepreneur.title);
                parts.push('</p>');
            }
            parts.push('</div>');
            parts.push('</div>'); // end image cover
            
            // Content section
            parts.push('<div style="padding: 20px; background: white; max-height: 300px; overflow-y: auto;">');
            
            // Description
            if (entrepreneur.description) {
                parts.push('<div style="margin-bottom: 16px;">');
                parts.push('<p style="margin: 0; color: #666; font-size: 14px; line-height: 1.5; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">');
                parts.push(entrepreneur.description);
                parts.push('</p>');
                parts.push('</div>');
            }
            
            // Contact info
            parts.push('<div style="margin-bottom: 16px;">');
            if (entrepreneur.address) {
                parts.push('<div style="display: flex; align-items: start; gap: 8px; margin-bottom: 8px;">');
                parts.push('<i class="fa-solid fa-location-dot" style="color: #7cb798; margin-top: 2px; font-size: 14px;"></i>');
                parts.push('<span style="color: #666; font-size: 13px; line-height: 1.4; flex: 1;">');
                parts.push(entrepreneur.address);
                parts.push('</span>');
                parts.push('</div>');
            }
            
            parts.push('<div style="display: flex; gap: 16px; flex-wrap: wrap;">');
            if (entrepreneur.phone) {
                parts.push('<div style="display: flex; align-items: center; gap: 6px;">');
                parts.push('<i class="fa-solid fa-phone" style="color: #7cb798; font-size: 13px;"></i>');
                parts.push('<a href="tel:' + entrepreneur.phone + '" style="color: #666; font-size: 13px; text-decoration: none; font-weight: 500;">');
                parts.push(entrepreneur.phone);
                parts.push('</a>');
                parts.push('</div>');
            }
            
            if (entrepreneur.website) {
                parts.push('<div style="display: flex; align-items: center; gap: 6px;">');
                parts.push('<i class="fa-solid fa-globe" style="color: #7cb798; font-size: 13px;"></i>');
                parts.push('<a href="' + entrepreneur.website + '" target="_blank" style="color: #666; font-size: 13px; text-decoration: none; font-weight: 500;">');
                parts.push('เว็บไซต์');
                parts.push('</a>');
                parts.push('</div>');
            }
            parts.push('</div>');
            parts.push('</div>'); // end contact info
            
            // Action buttons
            parts.push('<div style="display: flex; gap: 12px;">');
            parts.push('<a href="' + entrepreneur.url + '" style="flex: 1; display: inline-flex; align-items: center; justify-content: center; padding: 12px 20px; background: linear-gradient(135deg, #7cb798 0%, #5a9d7a 100%); color: white; text-decoration: none; border-radius: 10px; font-size: 14px; font-weight: 600; transition: all 0.3s ease; box-shadow: 0 3px 10px rgba(124, 183, 152, 0.3);" onmouseover="this.style.transform=\'translateY(-2px)\'; this.style.boxShadow=\'0 6px 20px rgba(124, 183, 152, 0.4)\';" onmouseout="this.style.transform=\'translateY(0)\'; this.style.boxShadow=\'0 3px 10px rgba(124, 183, 152, 0.3)\';">');
            parts.push('<i class="fa-solid fa-eye" style="margin-right: 8px;"></i>');
            parts.push('ดูรายละเอียด');
            parts.push('</a>');
            
            const directionsUrl = 'https://www.google.com/maps/dir/?api=1&destination=' + entrepreneur.lat + ',' + entrepreneur.lng + '&hl=th';
            parts.push('<a href="' + directionsUrl + '" target="_blank" style="display: inline-flex; align-items: center; padding: 12px 16px; background: white; color: #7cb798; text-decoration: none; border-radius: 10px; font-size: 14px; font-weight: 600; border: 2px solid #7cb798; transition: all 0.3s ease;" onmouseover="this.style.background=\'#7cb798\'; this.style.color=\'white\';" onmouseout="this.style.background=\'white\'; this.style.color=\'#7cb798\';">');
            parts.push('<i class="fa-solid fa-route" style="font-size: 16px;"></i>');
            parts.push('</a>');
            parts.push('</div>'); // end buttons
            
            parts.push('</div>'); // end content
            parts.push('</div>'); // end container
            
            return parts.join('');
        }
    </script>
    @endpush
@endif 