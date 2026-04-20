<x-filament-widgets::widget>
    <div style="background: linear-gradient(135deg, #1e1b4b 0%, #4338ca 100%); border-radius: 12px; padding: 24px; color: white; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06); border: 1px solid #312e81;">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div style="flex: 1;">
                <h2 style="font-size: 24px; font-weight: 800; margin: 0; letter-spacing: -0.025em; line-height: 1.2;">
                    ¡Bienvenido, {{ auth()->user()->name }}! 👋
                </h2>
                <p style="font-size: 14px; color: #e0e7ff; margin: 4px 0 16px 0; font-weight: 500;">
                    Panel de administración — Control total y optimizado.
                </p>
                
                <div style="display: flex; gap: 8px; align-items: center;">
                    <span style="background: rgba(255, 255, 255, 0.15); padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 700; text-transform: uppercase; border: 1px solid rgba(255, 255, 255, 0.2);">
                        {{ now()->translatedFormat('l, d F Y') }}
                    </span>
                    <span style="background: #ffffff; color: #4338ca; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 800; text-transform: uppercase; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                        Acceso Total
                    </span>
                </div>
            </div>
        </div>
    </div>
</x-filament-widgets::widget>
