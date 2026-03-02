    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <div>
            <h3 class="text-xl font-bold text-gray-800">Historial de Notas</h3>
            <p class="text-sm text-gray-500">Consulta y gestiona las observaciones del jugador</p>
        </div>

        <div class="flex items-center gap-2">
            <span class="text-xs font-medium text-gray-400 uppercase tracking-wider">Total: {{ $notes->total() }}</span>
        </div>
    </div>
