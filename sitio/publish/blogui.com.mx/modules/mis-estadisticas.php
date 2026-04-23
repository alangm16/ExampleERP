<style>
  .titulo-inicio {
    display: flex;
    align-items: center;
    gap: 10px;
    padding-left: 20px;
  }

  .titulo-inicio svg {
    width: 28px;
    height: 28px;
    margin: 0;
    padding: 0;
    display: block;
    transform: translateY(10px);
  }

  .titulo-inicio svg * {
    stroke: #363636;
    fill: none;
  }

  .dark .titulo-inicio svg * {
    stroke: #f2efe6;
    fill: none;
  }

  .titulo-inicio h1 {
    margin: 0;
    padding: 0;
    font-size: clamp(1.5rem, 4vw, 2rem);
  }

  .perfil-separador {
    width: 100%;
    height: 1px;
    background: #D6D5D5;
    margin-top: 10px;
    margin-bottom: 30px;
  }

  .dp-container {
    border-radius: 20px;
    max-width: 100%;
    overflow-x: hidden;
  }

  .dark .perfil-separador {
    background: #444;
  }

  /* ===== ESTILOS MODO CLARO ===== */
  .time-filter-btn {
    border: 1px solid #dee2e6;
    color: #6c757d;
  }

  .time-filter-btn:hover {
    border-color: #ff8b87;
    border-width: 4px;
    color: #ff8b87;
  }

  .stat-card {
    background: #fff;
    border: 1px solid #dee2e6;
  }

  .stat-card:hover {
    border-color: #ff8b87;
    border-width: 2px;
    box-shadow: 0 4px 12px rgba(255, 139, 135, 0.15);
  }

  .stat-card h3 {
    color: #6c757d;
  }

  .stat-value {
    color: #333333;
  }

  .content-tabs {
    background-color: #e9ecef;
  }

  .content-tabs::-webkit-scrollbar-track {
    background: #f5f5f5;
  }

  .content-tabs::-webkit-scrollbar-thumb {
    background: #ff8b87;
  }

  .content-tab {
    color: #6c757d;
  }

  .content-tab:hover {
    color: #333333;
    background-color: rgba(255, 139, 135, 0.1);
  }

  .chart-card {
    background: #fff;
    border: 1px solid #dee2e6;
  }

  .chart-card:hover {
    border-color: #ff8b87;
    border-width: 4px;
    box-shadow: 0 8px 24px rgba(255, 139, 135, 0.15);
  }

  .chart-header h3 {
    color: #333333;
  }

  .chart-subtitle {
    color: #6c757d;
  }

  .bar-label-text {
    color: #333333;
  }

  .bar-track {
    background: #e9ecef;
  }

  .completion-item-text {
    color: #333333;
  }

  .completion-item-bar-track {
    background: #e9ecef;
  }

  .loading,
  .empty-state {
    color: #6c757d;
  }

  .user-item {
    background: #f8f9fa;
    border: 1px solid #dee2e6;
  }

  .user-item:hover {
    background: #e9ecef;
  }

  .user-name {
    color: #333333;
  }

  .user-detail {
    color: #6c757d;
  }

  .legend-label {
    color: #6c757d;
  }

  .legend-value {
    color: #333333;
  }

  /* ===== ESTILOS MODO OSCURO ===== */
  .dark .time-filter-btn {
    border: 1px solid #555;
    color: #a0a0a0;
  }

  .dark .time-filter-btn.active {
    background: #ff8b87;
    border-color: #ff8b87;
    border-width: 4px;
    color: #fff;
  }

  .dark .stat-card {
    background: transparent;
    border: 2px solid #ff8b87;
  }

  .dark .stat-card:hover {
    border-color: #ff8b87;
    border-width: 2px;
    box-shadow: 0 4px 12px rgba(255, 139, 135, 0.15);
  }

  .dark .stat-card h3 {
    color: #a0a0a0;
    font-family: Inter, ui-sans-serif, system-ui, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", Segoe UI Symbol, "Noto Color Emoji";
  }

  .dark .stat-icon {
    background: rgba(255, 139, 135, 0.15);
  }

  .dark .stat-value {
    color: #fff;
    font-family: "Playfair Display", ui-serif, Georgia, Cambria, "Times New Roman", Times, serif;
  }

  .dark .stat-card:nth-child(3) .stat-value {
    font-size: 1.5rem;
  }

  .dark .content-tabs {
    background-color: #3a3a3a;
    scrollbar-color: #ff8b87 #2a2a2a;
  }

  .dark .content-tabs::-webkit-scrollbar-track {
    background: #2a2a2a;
  }

  .dark .content-tab {
    color: #a0a0a0;
  }

  .dark .content-tab:hover {
    color: #fff;
    background-color: #ff8b87;
  }

  .dark .content-tab.active {
    color: #fff;
    background-color: #ff8b87;
  }

  .dark .chart-card {
    background: rgba(42, 42, 42, 0.3);
    border: 4px solid rgba(255, 139, 135, 0.3);
    backdrop-filter: blur(10px);
  }

  .dark .chart-card:hover {
    border-color: rgba(255, 139, 135, 0.6);
    border-width: 4px;
    box-shadow: 0 8px 24px rgba(255, 139, 135, 0.15);
  }

  .dark .chart-header h3 {
    color: #fff;
    font-size: clamp(16px, 2.5vw, 18px);
    font-family: "Playfair Display", ui-serif, Georgia, Cambria, "Times New Roman", Times, serif;
  }

  .dark .chart-subtitle {
    color: #888;
    font-family: Inter, ui-sans-serif, system-ui, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", Segoe UI Symbol, "Noto Color Emoji";
  }

  .dark .bar-label-text {
    color: #e0e0e0;
  }

  .dark .bar-track {
    background: #2a2a2a;
  }

  .dark .completion-item-text {
    color: #e0e0e0;
  }

  .dark .completion-item-bar-track {
    background: #2a2a2a;
  }

  .dark .loading,
  .dark .empty-state {
    color: #a0a0a0;
  }

  .dark .user-item {
    background: #2a2a2a;
    border: none;
  }

  .dark .user-item:hover {
    background: #333;
  }

  .dark .user-name {
    color: #fff;
  }

  .dark .user-detail {
    color: #a0a0a0;
  }

  .dark .legend-label {
    color: #a0a0a0;
  }

  .dark .legend-value {
    color: #fff;
  }

  /* ===== FILTROS DE TIEMPO ===== */
  .time-filters {
    display: flex;
    gap: 12px;
    margin: 2rem 0 3rem 20px;
    flex-wrap: wrap;
  }

  .time-filter-btn {
    padding: 0.2rem 0.8rem;
    border-radius: 25px;
    background: transparent;
    font-size: 14px;
    font-weight: 600;
    font-family: Inter, ui-sans-serif, system-ui, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", Segoe UI Symbol, "Noto Color Emoji";
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    white-space: nowrap;
  }

  .time-filter-btn.active {
    background: #ff8b87;
    border-color: #ff8b87;
    border-width: 4px;
    color: #fff;
    transform: scale(1.05);
  }

  /* ===== STATS GRID (KPIs) ===== */
  .stats-grid {
  display: grid;
  grid-template-columns: repeat(4, minmax(180px, 280px));
  gap: 20px;
  margin: 0 20px 3rem 20px;
  max-width: 100%;
  justify-content: center;
}

  .stat-card {
    border-radius: 20px;
    padding: 24px;
    transition: all 0.3s ease;
    position: relative;
    min-width: 0;
    animation: slideUp 0.4s ease-out;
    animation-fill-mode: both;
  }

  .stat-card:hover {
    transform: translateY(-2px);
  }

  .stat-card:nth-child(1) { animation-delay: 0.05s; }
  .stat-card:nth-child(2) { animation-delay: 0.1s; }
  .stat-card:nth-child(3) { animation-delay: 0.15s; }
  .stat-card:nth-child(4) { animation-delay: 0.2s; }

  .stat-card-header {
    position: relative;
    margin-bottom: 0;
  }

  .stat-card-content {
    display: flex;
    flex-direction: column;
    gap: 4px;
    padding-right: 60px;
  }

  .stat-card h3 {
    font-size: clamp(11px, 2vw, 13px);
    font-weight: 500;
    margin: 0;
    text-transform: none;
    letter-spacing: 0;
    line-height: 1.4;
    font-family: Inter, ui-sans-serif, system-ui, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", Segoe UI Symbol, "Noto Color Emoji";
  }

  .stat-icon {
    position: absolute;
    top: 0;
    right: 0;
    width: 48px;
    height: 48px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(255, 139, 135, 0.1);
    color: #ff8b87;
    flex-shrink: 0;
  }

  .stat-icon svg {
    width: 28px;
    height: 28px;
    stroke: currentColor;
    fill: none;
    stroke-width: 2;
  }

  .stat-value {
    font-size: clamp(1.2rem, 4vw, 1.7rem);
    font-weight: 300;
    margin: 0;
    line-height: 1;
    font-family: "Playfair Display", ui-serif, Georgia, Cambria, "Times New Roman", Times, serif;
  }

  .stats-grid .stat-card:nth-child(3) .stat-value {
    font-size: 1.5rem;
  }

  #actividad-panel .stat-value {
    font-size: 1.5rem;
  }

  /* ===== TABS DE CONTENIDO ===== */
  .content-tabs {
    display: flex;
    gap: 8px;
    margin: 0 20px 2rem 20px;
    padding: 5px;
    border-radius: 10px;
    width: fit-content;
    max-width: calc(100% - 40px);
    overflow-x: auto;
    scrollbar-width: thin;
    scrollbar-color: #ff8b87 #f5f5f5;
  }

  .content-tabs::-webkit-scrollbar {
    height: 6px;
  }

  .content-tabs::-webkit-scrollbar-thumb {
    background: #ff8b87;
    border-radius: 3px;
  }

  .content-tab {
    padding: 10px 16px;
    background: transparent;
    border: none;
    font-size: 0.8rem !important;
    font-weight: 500;
    font-family: Inter, ui-sans-serif, system-ui, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", Segoe UI Symbol, "Noto Color Emoji";
    cursor: pointer;
    position: relative;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 8px;
    border-radius: 8px;
    white-space: nowrap;
    flex-shrink: 0;
  }

  .content-tab svg {
    width: 18px;
    height: 18px;
    stroke: currentColor;
    fill: none;
  }

  .content-tab span {
    font-size: 0.8rem !important;
    font-weight: 500;
    font-family: Inter, ui-sans-serif, system-ui, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", Segoe UI Symbol, "Noto Color Emoji";
  }

  .content-tab.active {
    color: #fff;
    background-color: #ff8b87;
  }

  /* ===== SECCIÓN DE GRÁFICAS ===== */
  .charts-section {
    margin: 0 20px 3rem 20px;
    animation: fadeIn 0.3s ease-in-out;
  }

  .charts-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(min(100%, 450px), 1fr));
    gap: 20px;
    min-height: 200px;
    position: relative;
  }

  .chart-card {
    border-radius: 20px;
    padding: clamp(20px, 4vw, 28px);
    transition: all 0.3s ease;
    animation: slideUp 0.4s ease-out;
    animation-fill-mode: both;
    min-width: 0;
  }

  .chart-card:hover {
    transform: translateY(-2px);
  }

  .chart-card:nth-child(1) { animation-delay: 0.05s; }
  .chart-card:nth-child(2) { animation-delay: 0.1s; }
  .chart-card:nth-child(3) { animation-delay: 0.15s; }

  .chart-header {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 10px;
  }

  .chart-header svg {
    width: 20px;
    height: 20px;
    stroke: #ff8b87;
    fill: none;
    flex-shrink: 0;
  }

  .chart-header h3 {
    font-size: clamp(16px, 2.5vw, 18px);
    font-weight: 300;
    margin: 0;
    line-height: 1.3;
    font-family: "Playfair Display", ui-serif, Georgia, Cambria, "Times New Roman", Times, serif;
  }

  .chart-subtitle {
    font-size: clamp(12px, 2vw, 13px);
    margin: 0 0 24px 0;
    font-weight: 400;
    line-height: 1.4;
    font-family: Inter, ui-sans-serif, system-ui, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", Segoe UI Symbol, "Noto Color Emoji";
  }

  .chart-subtitle span {
    font-size: inherit;
    font-weight: inherit;
    line-height: inherit;
    font-family: inherit;
  }

  /* ===== BARRAS HORIZONTALES ===== */
  .bar-chart {
    display: flex;
    flex-direction: column;
    gap: 20px;
  }

  .bar-item {
    display: flex;
    flex-direction: column;
    gap: 10px;
    animation: slideUp 0.3s ease-out;
    animation-fill-mode: both;
  }

  .bar-item:nth-child(1) { animation-delay: 0.05s; }
  .bar-item:nth-child(2) { animation-delay: 0.1s; }
  .bar-item:nth-child(3) { animation-delay: 0.15s; }
  .bar-item:nth-child(4) { animation-delay: 0.2s; }
  .bar-item:nth-child(5) { animation-delay: 0.25s; }

  .bar-label {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: clamp(12px, 2vw, 14px);
    margin-bottom: 4px;
    gap: 10px;
    flex-wrap: wrap;
  }

  .bar-label-text {
    font-size: clamp(12px, 2vw, 14px);
    font-weight: 400;
    flex: 1;
    min-width: 0;
    overflow: hidden;
    text-overflow: ellipsis;
  }

  .bar-label-value {
    color: #ff8b87;
    font-weight: 600;
    font-size: clamp(12px, 2vw, 14px);
    white-space: nowrap;
  }

  .bar-track {
    width: 100%;
    height: 12px;
    border-radius: 6px;
    overflow: hidden;
    position: relative;
  }

  .bar-fill {
    height: 100%;
    background: linear-gradient(90deg, #ff8b87, #ff6b67);
    border-radius: 6px;
    transition: width 0.8s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 0 10px rgba(255, 139, 135, 0.3);
  }

  /* ===== LISTA DE COMPLETION ===== */
  .completion-list {
    display: flex;
    flex-direction: column;
    gap: 20px;
  }

  .completion-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 0;
    border-bottom: none;
    animation: slideUp 0.3s ease-out;
    animation-fill-mode: both;
    flex-wrap: wrap;
  }

  .completion-item:nth-child(1) { animation-delay: 0.05s; }
  .completion-item:nth-child(2) { animation-delay: 0.1s; }
  .completion-item:nth-child(3) { animation-delay: 0.15s; }
  .completion-item:nth-child(4) { animation-delay: 0.2s; }
  .completion-item:nth-child(5) { animation-delay: 0.25s; }

  .completion-item:last-child {
    padding-bottom: 0;
  }

  .completion-item-text {
    font-size: clamp(12px, 2vw, 14px);
    font-weight: 400;
    flex: 1;
    min-width: 120px;
    overflow: hidden;
    text-overflow: ellipsis;
  }

  .completion-item-bar-container {
    flex: 2;
    max-width: 400px;
    min-width: 150px;
    position: relative;
  }

  .completion-item-bar-track {
    width: 100%;
    height: 12px;
    border-radius: 6px;
    overflow: hidden;
    position: relative;
  }

  .completion-item-bar-fill {
    height: 100%;
    background: linear-gradient(90deg, #ff8b87, #ff6b67);
    border-radius: 6px;
    transition: width 0.8s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 0 10px rgba(255, 139, 135, 0.3);
  }

  .completion-item-percent {
    color: #ff8b87;
    font-size: clamp(14px, 2.5vw, 16px);
    font-weight: 700;
    min-width: 50px;
    text-align: right;
    white-space: nowrap;
  }

  /* ===== LOADING Y EMPTY STATE ===== */
  .loading,
  .empty-state {
    text-align: center;
    padding: clamp(40px, 8vw, 60px) clamp(20px, 4vw, 40px);
    animation: fadeIn 0.3s ease-in-out;
    min-height: 200px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
  }

  .loading p,
  .empty-state p {
    margin: 0;
    font-size: clamp(13px, 2.5vw, 15px);
    font-weight: 400;
  }

  .loading p::after {
    content: '';
    animation: dots 1.5s steps(4, end) infinite;
  }

  .loading::before {
    content: '';
    width: 40px;
    height: 40px;
    border: 3px solid rgba(255, 139, 135, 0.1);
    border-top-color: #ff8b87;
    border-radius: 50%;
    animation: spin 0.8s linear infinite;
    margin-bottom: 20px;
  }

  /* ===== LISTA DE USUARIOS ===== */
  .user-list {
    display: flex;
    flex-direction: column;
    gap: 16px;
  }

  .user-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px;
    border-radius: 12px;
    transition: all 0.3s ease;
    animation: slideUp 0.3s ease-out;
    animation-fill-mode: both;
  }

  .user-item:nth-child(1) { animation-delay: 0.05s; }
  .user-item:nth-child(2) { animation-delay: 0.1s; }
  .user-item:nth-child(3) { animation-delay: 0.15s; }
  .user-item:nth-child(4) { animation-delay: 0.2s; }
  .user-item:nth-child(5) { animation-delay: 0.25s; }

  .user-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #ff8b87;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-weight: 600;
    font-size: 14px;
    flex-shrink: 0;
    overflow: hidden;
  }

  .user-avatar-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 50%;
  }

  .user-info {
    flex: 1;
    min-width: 0;
  }

  .user-name {
    font-size: clamp(13px, 2vw, 14px);
    font-weight: 500;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    margin-bottom: 10px;
  }

  .user-detail {
    font-size: clamp(11px, 1.8vw, 12px);
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    margin-left: 10px;
    margin-bottom: 10px;
  }

  .user-count {
    color: #ff8b87;
    font-size: clamp(12px, 2.5vw, 14px);
    font-weight: 600;
    flex-shrink: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 42px;
    height: 32px;
    border-radius: 9999px;
    border: 1px solid #ff8b87;
    padding: 0 8px;
    background: transparent;
  }

  /* ===== GRÁFICA DE DONA ===== */
  .chart-audiencia {
    grid-column: 1 / -1;
  }

  .chart-scroll-depth {
    grid-column: 1 / -1;
  }

  .chart-scroll-depth .chart-header {
    text-align: center;
  }

  .chart-scroll-depth .scroll-depth-container {
    display: flex;
    gap: 30px;
    align-items: flex-start;
    justify-content: center;
    margin-top: 20px;
    flex-wrap: wrap;
    width: fit-content;
    max-width: 900px;
    margin-left: auto;
    margin-right: auto;
    padding: 0;
    box-sizing: border-box;
  }

  .chart-scroll-depth .scroll-depth-chart {
    flex: 0 0 120px;
    display: flex;
    justify-content: center;
  }

  .chart-scroll-depth .scroll-depth-stats {
    flex: 0 0 auto;
    min-width: 250px;
    max-width: 400px;
  }

  .pie-chart-container {
    display: flex;
    align-items: center;
    justify-content: center;
    margin-top: 20px;
    padding: 20px 0;
  }

  #lectoresPorSexoChart,
  #lectoresPorEdadChart {
    max-width: min(300px, 50vw);
    max-height: min(300px, 50vw);
    width: 100%;
    height: auto;
  }

  .donut-chart-container {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: clamp(30px, 6vw, 60px);
    margin-top: 20px;
    flex-wrap: wrap;
  }

  #audienciaChart {
    max-width: min(200px, 40vw);
    max-height: min(200px, 40vw);
    width: 100%;
    height: auto;
  }

  .donut-legend {
    display: flex;
    flex-direction: column;
    gap: 16px;
    flex: 1;
    min-width: 200px;
  }

  .legend-item {
    display: flex;
    align-items: center;
    gap: 12px;
  }

  .legend-color {
    width: 16px;
    height: 16px;
    border-radius: 4px;
    flex-shrink: 0;
  }

  .legend-label {
    font-size: clamp(12px, 2vw, 14px);
    flex: 1;
  }

  .legend-value {
    font-size: clamp(12px, 2vw, 14px);
    font-weight: 600;
  }

  /* ===== ANIMACIONES ===== */
  @keyframes fadeIn {
    from {
      opacity: 0;
      transform: translateY(10px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  @keyframes slideUp {
    from {
      opacity: 0;
      transform: translateY(20px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  @keyframes dots {
    0%, 20% { content: ''; }
    40% { content: '.'; }
    60% { content: '..'; }
    80%, 100% { content: '...'; }
  }

  @keyframes spin {
    to { transform: rotate(360deg); }
  }

  /* ===== RESPONSIVE BREAKPOINTS ===== */
  
  /* Tablets y pantallas medianas */
  @media (max-width: 1200px) {
  .stats-grid {
    grid-template-columns: repeat(2, 1fr);
    gap: 15px;
    margin: 0 15px 2rem 15px;
  }

  .charts-grid {
    grid-template-columns: 1fr;
  }

  .time-filters {
    margin: 1.5rem 15px 2rem 15px;
  }

  .content-tabs {
    margin: 0 15px 1.5rem 15px;
  }

  .charts-section {
    margin: 0 15px 2rem 15px;
  }

  }

  /* Tablets pequeños */
  @media (max-width: 768px) {
     .titulo-inicio {
    padding-left: 15px;
  }

  .stats-grid {
    grid-template-columns: repeat(2, 1fr);
    gap: 12px;
    margin: 0 15px 2rem 15px;
  }

  .stat-card {
    padding: 18px;
  }

  .time-filters {
    margin: 1.5rem 15px 2rem 15px;
    gap: 10px;
  }

  .time-filter-btn {
    padding: 8px 18px;
    font-size: 13px;
  }

  .content-tabs {
    margin: 0 15px 1.5rem 15px;
    gap: 6px;
  }

  .content-tab {
    padding: 8px 14px;
  }

  .chart-card {
    padding: 20px;
  }

  .bar-chart,
  .completion-list {
    gap: 16px;
  }

  .completion-item {
    flex-direction: column;
    align-items: flex-start;
    gap: 10px;
  }

  .completion-item-bar-container {
    width: 100%;
    max-width: 100%;
  }

  .completion-item-percent {
    align-self: flex-end;
  }

  .donut-chart-container {
    flex-direction: column;
    gap: 30px;
  }

  .user-detail {
    margin-left: 5px;
    margin-bottom: 10px;
  }
  }

  /* Móviles */
  @media (max-width: 600px) {
     .titulo-inicio {
    padding-left: 10px;
  }

  .titulo-inicio svg {
    width: 19px !important;
    height: 19px !important;
    transform: translateY(14px) !important;
  }

  .stats-grid {
    grid-template-columns: 1fr;
    gap: 12px;
    margin: 0 10px 1.5rem 10px;
  }

  .stat-card {
    padding: 16px;
  }

  .time-filters {
    margin: 1.5rem 10px 2rem 10px;
    gap: 8px;
  }

  .content-tabs {
    margin: 0 10px 1.5rem 10px;
  }

  .charts-section {
    margin: 0 10px 2rem 10px;
  }

  .chart-card {
    padding: 16px;
  }

  .bar-label {
    flex-direction: column;
    align-items: flex-start;
    gap: 6px;
  }

  .bar-label-value {
    align-self: flex-end;
  }

  .user-item {
    padding: 10px;
    gap: 10px;
  }

  .user-avatar {
    width: 36px;
    height: 36px;
    font-size: 13px;
  }

  .donut-legend {
    min-width: unset;
    width: 100%;
  }
  }

  /* Móviles muy pequeños */
  @media (max-width: 380px) {
   .time-filter-btn {
    padding: 6px 14px;
    font-size: 12px;
  }

  .content-tab {
    padding: 8px 12px;
    font-size: 0.8rem !important;
  }

  .content-tab svg {
    width: 16px;
    height: 16px;
  }

  .chart-card {
    padding: 14px;
  }

  .bar-chart,
  .completion-list {
    gap: 14px;
  }
  }

  .dp-container {
    transition: min-height 0.3s ease;
  }

  .time-filter-btn {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  }

  #seguidoresChart {
    max-height: 250px;
  }

  .dark #seguidoresChart {
    filter: brightness(1.1);
  }

  /* ===== PROFUNDIDAD DE SCROLL ===== */
  .scroll-depth-container {
    display: flex;
    gap: 30px;
    align-items: flex-start;
    justify-content: center;
    margin-top: 20px;
    flex-wrap: wrap;
    width: 100%;
    max-width: 900px;
    margin-left: auto;
    margin-right: auto;
    padding: 0;
    box-sizing: border-box;
  }

  .scroll-depth-chart {
    flex: 0 0 120px;
    display: flex;
    justify-content: center;
  }

  .scroll-bar-container {
    width: 80px;
    height: 200px;
    display: flex;
    align-items: flex-end;
    justify-content: center;
  }

  .scroll-bar-track {
    width: 60px;
    height: 100%;
    background: #e9ecef;
    border-radius: 30px;
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: flex-end;
  }

  .dark .scroll-bar-track {
    background: #2a2a2a;
  }

  .scroll-bar-fill {
    width: 100%;
    background: linear-gradient(180deg, #ff8b87 0%, #ff6b67 100%);
    border-radius: 30px;
    position: relative;
    transition: height 0.8s cubic-bezier(0.4, 0, 0.2, 1);
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 40px;
  }

  .scroll-bar-percentage {
    color: #fff;
    font-size: 1.2rem;
    font-weight: 700;
    font-family: "Playfair Display", ui-serif, Georgia, Cambria, "Times New Roman", Times, serif;
    text-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
  }

  .scroll-depth-stats {
    flex: 0 1 400px;
    min-width: 250px;
  }

  .scroll-stat-header {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 12px;
  }

  .scroll-stat-icon {
    width: 12px;
    height: 12px;
    background: #ff8b87;
    border-radius: 2px;
    flex-shrink: 0;
  }

  .scroll-stat-header h4 {
    margin: 0;
    font-size: clamp(14px, 2vw, 16px);
    font-weight: 600;
    color: #333333;
    font-family: Inter, ui-sans-serif, system-ui, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", Segoe UI Symbol, "Noto Color Emoji";
  }

  .dark .scroll-stat-header h4 {
    color: #fff;
  }

  .scroll-stat-description {
    margin: 0 0 20px 0;
    font-size: clamp(12px, 2vw, 14px);
    color: #6c757d;
    font-family: Inter, ui-sans-serif, system-ui, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", Segoe UI Symbol, "Noto Color Emoji";
  }

  .dark .scroll-stat-description {
    color: #a0a0a0;
  }

  .scroll-stat-list {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: 12px;
  }

  .scroll-stat-item {
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: clamp(12px, 2vw, 14px);
  }

  .scroll-stat-percentage {
    color: #ff8b87;
    font-weight: 700;
    min-width: 45px;
    font-family: "Playfair Display", ui-serif, Georgia, Cambria, "Times New Roman", Times, serif;
  }

  .scroll-stat-text {
    font-size: clamp(12px, 2vw, 14px);
    color: #333333;
    font-family: Inter, ui-sans-serif, system-ui, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", Segoe UI Symbol, "Noto Color Emoji";
  }

  .dark .scroll-stat-text {
    color: #e0e0e0;
  }

  @media (max-width: 768px) {
    .scroll-depth-container {
      flex-direction: column;
      gap: 20px;
      padding: 0 10px;
      max-width: 100%;
    }

    .scroll-depth-chart {
      width: 100%;
      justify-content: center;
    }

    .scroll-bar-container {
      width: 100%;
      height: 150px;
      justify-content: center;
    }

    .scroll-bar-track {
      width: 50px;
    }

    .scroll-depth-stats {
      max-width: 100%;
      width: 100%;
    }
  }
</style>

<main>
  <?php include_once $ref_rel . "menu-lateral.php"; ?>
  <div id="vue-estadisticas">
    <div class="perfil-titulo" style="z-index: 2;">
      <div class="titulo-inicio">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" class="menu-icon" viewBox="0 0 24 24">
          <path d="M4 20h2V10H4zm7 0h2V4h-2zm7 0h2V14h-2z" />
        </svg>
        <h1>Tus estadísticas<span>.</span></h1>
      </div>
      <div class="perfil-separador"></div>
    </div>

    <section class="main-articulos">
      <div class="dp-container">

        <!-- Filtros de tiempo -->
        <div class="time-filters">
          <button class="time-filter-btn" :class="{ active: periodoActivo === 'semana' }"
            @click="cambiarPeriodo('semana')" aria-label="Filtrar por semana">
            Semana
          </button>

          <button class="time-filter-btn" :class="{ active: periodoActivo === 'mes' }" 
            @click="cambiarPeriodo('mes')" aria-label="Filtrar por mes">
            Mes
          </button>

          <button class="time-filter-btn" :class="{ active: periodoActivo === 'anio' }" 
            @click="cambiarPeriodo('anio')" aria-label="Filtrar por año">
            Año
          </button>
        </div>

        <!-- Loader -->
        <div v-if="loadingKpis" class="loading" role="status" aria-live="polite">
          <p>Cargando estadísticas</p>
        </div>

        <!-- KPIs -->
        <div v-else-if="kpis" class="stats-grid">

          <!-- Lectores -->
          <div class="stat-card">
            <div class="stat-card-header">
              <div class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                  <circle cx="9" cy="7" r="4"></circle>
                  <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                  <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                </svg>
              </div>
              <div class="stat-card-content">
                <h3>Lectores totales</h3>
                <div class="stat-value" aria-label="Lectores totales">
                  {{ kpis.totalReaders }}
                </div>
              </div>
            </div>
          </div>

          <!-- Total bloguis -->
          <div class="stat-card">
            <div class="stat-card-header">
              <div class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                  <polyline points="14 2 14 8 20 8"></polyline>
                  <line x1="16" y1="13" x2="8" y2="13"></line>
                  <line x1="16" y1="17" x2="8" y2="17"></line>
                  <polyline points="10 9 9 9 8 9"></polyline>
                </svg>
              </div>
              <div class="stat-card-content">
                <h3>Bloguis publicados</h3>
                <div class="stat-value" aria-label="Total de bloguis publicados">
                  {{ kpis.totalPosts }}
                </div>
              </div>
            </div>
          </div>

          <!-- Tasa lectura -->
          <div class="stat-card">
            <div class="stat-card-header">
              <div class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                  <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                </svg>
              </div>
              <div class="stat-card-content">
                <h3>Tasa de lectura</h3>
                <div class="stat-value" aria-label="Tasa de lectura en porcentaje">
                  {{ kpis.readingRate }}%
                </div>
              </div>
            </div>
          </div>

          <!-- Likes -->
          <div class="stat-card">
            <div class="stat-card-header">
              <div class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                </svg>
              </div>
              <div class="stat-card-content">
                <h3>Me gusta recibidos</h3>
                <div class="stat-value" aria-label="Me gusta recibidos">
                  {{ kpis.totalLikes }}
                </div>
              </div>
            </div>
          </div>

        </div>

        <!-- Tabs de navegación -->
        <div class="content-tabs" role="tablist">
          <button class="content-tab" 
            :class="{ active: tabActivo === 'interacciones' }"
            @click="tabActivo = 'interacciones'"
            role="tab"
            :aria-selected="tabActivo === 'interacciones'"
            aria-controls="interacciones-panel">
            <svg viewBox="0 0 24 24" aria-hidden="true">
              <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
              <circle cx="8.5" cy="7" r="4"></circle>
              <polyline points="17 11 19 13 23 9"></polyline>
            </svg>
            <span>Interacciones conmigo</span>
          </button>

          <button class="content-tab" 
            :class="{ active: tabActivo === 'contenido' }" 
            @click="tabActivo = 'contenido'"
            role="tab"
            :aria-selected="tabActivo === 'contenido'"
            aria-controls="contenido-panel">
            <svg viewBox="0 0 24 24" aria-hidden="true">
              <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
              <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
            </svg>
            <span>Contenido</span>
          </button>

          <button class="content-tab" 
            v-if="false"
            :class="{ active: tabActivo === 'descubrimiento' }"
            @click="tabActivo = 'descubrimiento'"
            role="tab"
            :aria-selected="tabActivo === 'descubrimiento'"
            aria-controls="descubrimiento-panel">
            <svg viewBox="0 0 24 24" aria-hidden="true">
              <circle cx="11" cy="11" r="8"></circle>
              <path d="m21 21-4.35-4.35"></path>
            </svg>
            <span>Descubrimiento</span>
          </button>

          <button class="content-tab" 
            :class="{ active: tabActivo === 'actividad' }" 
            @click="tabActivo = 'actividad'"
            role="tab"
            :aria-selected="tabActivo === 'actividad'"
            aria-controls="actividad-panel">
            <svg viewBox="0 0 24 24" aria-hidden="true">
              <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline>
            </svg>
            <span>Mi actividad</span>
          </button>
        </div>

        <!-- TAB: INTERACCIONES -->
        <div v-if="tabActivo === 'interacciones'" 
          class="charts-section" 
          id="interacciones-panel"
          role="tabpanel"
          aria-labelledby="interacciones-tab">
          
          <div v-if="loadingInteracciones" class="loading" role="status" aria-live="polite">
            <p>Cargando interacciones</p>
          </div>

          <div v-else-if="!interaccionesData.topComentadores || 
                         (interaccionesData.topComentadores.length === 0 && 
                          interaccionesData.seguidoresRecientes.length === 0 && 
                          interaccionesData.topLikes.length === 0 &&
                          (!interaccionesData.seguidoresPorMes || interaccionesData.seguidoresPorMes.length === 0))" 
               class="empty-state"
               role="status">
            <p>No hay interacciones disponible</p>
          </div>

          <div v-else class="charts-grid">

            <!-- Gráfica de Nuevos Seguidores por Mes -->
            <article class="chart-card"
              v-if="interaccionesData.seguidoresPorMes && interaccionesData.seguidoresPorMes.length > 0">
              <div class="chart-header">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                  <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline>
                </svg>
                <h3>Nuevos seguidores</h3>
              </div>
              <p class="chart-subtitle">
                <span v-if="periodoActivo === 'semana'">Evolución de seguidores por día (última semana)</span>
                <span v-else-if="periodoActivo === 'mes'">Evolución de seguidores por día (último mes)</span>
                <span v-else-if="periodoActivo === 'anio'">Evolución de seguidores por mes (último año)</span>
                <span v-else>Evolución de seguidores por mes</span>
              </p>
              
              <div style="position: relative; height: 250px; margin-top: 20px;">
                <canvas id="seguidoresChart" 
                  role="img"
                  aria-label="Gráfica de barras mostrando nuevos seguidores por mes">
                </canvas>
              </div>
            </article>

            <!-- Seguidores Recientes -->
            <article class="chart-card"
              v-if="interaccionesData.seguidoresRecientes && interaccionesData.seguidoresRecientes.length > 0">
              <div class="chart-header">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                  <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                  <circle cx="8.5" cy="7" r="4"></circle>
                  <line x1="20" y1="8" x2="20" y2="14"></line>
                  <line x1="23" y1="11" x2="17" y2="11"></line>
                </svg>
                <h3>Seguidores Recientes</h3>
              </div>
              <p class="chart-subtitle">Últimas personas que te siguen</p>

              <div class="user-list" role="list">
                <div class="user-item" 
                  v-for="user in interaccionesData.seguidoresRecientes.slice(0, 5)"
                  :key="user.ID_FOLLOWER || user.id_usuario"
                  role="listitem">
                  <div class="user-avatar" 
                    :aria-label="`Avatar de ${user.NOMBRE || 'Usuario'}`"
                    @click="irAPerfil(user.ID_FOLLOWER)"
                    style="cursor: pointer;">
                    <img v-if="user.FOTO_PERFIL" 
                      :src="getFotoPerfilUrl(user.FOTO_PERFIL)" 
                      :alt="`Foto de ${user.NOMBRE || 'Usuario'}`"
                      class="user-avatar-img"
                      @error="handleImageError($event)">
                    <img v-else 
                      src="./assets/images/perfil_cuadrado.svg" 
                      :alt="`Avatar de ${user.NOMBRE || 'Usuario'}`"
                      class="user-avatar-img">
                  </div>
                  <div class="user-info">
                    <div class="user-name" 
                      @click="irAPerfil(user.ID_FOLLOWER)"
                      style="cursor: pointer;">{{ user.NOMBRE || 'Usuario' }}</div>
                    <div class="user-detail">{{ formatearFecha(user.FECHA_CREACION) }}</div>
                  </div>
                </div>
              </div>
            </article>

            <!-- Top Comentadores -->
            <article class="chart-card"
              v-if="interaccionesData.topComentadores && interaccionesData.topComentadores.length > 0">
              <div class="chart-header">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                  <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                </svg>
                <h3>Top Comentadores</h3>
              </div>
              <p class="chart-subtitle">Usuarios que más comentan en tus posts</p>

              <div class="user-list" role="list">
                <div class="user-item" 
                  v-for="user in interaccionesData.topComentadores.slice(0, 5)"
                  :key="user.id_usuario"
                  role="listitem">
                  <div class="user-avatar" 
                    :aria-label="`Avatar de ${user.NOMBRE || 'Usuario'}`"
                    @click="irAPerfil(user.id_usuario)"
                    style="cursor: pointer;">
                    <img v-if="user.FOTO_PERFIL" 
                      :src="getFotoPerfilUrl(user.FOTO_PERFIL)" 
                      :alt="`Foto de ${user.NOMBRE || 'Usuario'}`"
                      class="user-avatar-img"
                      @error="handleImageError($event)">
                    <img v-else 
                      src="./assets/images/perfil_cuadrado.svg" 
                      :alt="`Avatar de ${user.NOMBRE || 'Usuario'}`"
                      class="user-avatar-img">
                  </div>
                  <div class="user-info">
                    <div class="user-name" 
                      @click="irAPerfil(user.id_usuario)"
                      style="cursor: pointer;">{{ user.NOMBRE || 'Usuario' }}</div>
                    <div class="user-detail">{{ user.username }}</div>
                  </div>
                  <div class="user-count" :aria-label="`${user.total_comentarios} comentarios`">
                    {{ user.total_comentarios }}
                  </div>
                </div>
              </div>
            </article>

            <!-- Top Likes -->
            <article class="chart-card" 
              v-if="interaccionesData.topLikes && interaccionesData.topLikes.length > 0">
              <div class="chart-header">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                  <path
                    d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z">
                  </path>
                </svg>
                <h3>Top Me Gusta</h3>
              </div>
              <p class="chart-subtitle">Usuarios que más likes te dan</p>

              <div class="user-list" role="list">
                <div class="user-item" 
                  v-for="user in interaccionesData.topLikes.slice(0, 5)" 
                  :key="user.id_usuario"
                  role="listitem">
                  <div class="user-avatar" 
                    :aria-label="`Avatar de ${user.nombre || 'Usuario'}`"
                    @click="irAPerfil(user.id_usuario)"
                    style="cursor: pointer;">
                    <img v-if="user.FOTO_PERFIL" 
                      :src="getFotoPerfilUrl(user.FOTO_PERFIL)" 
                      :alt="`Foto de ${user.nombre || 'Usuario'}`"
                      class="user-avatar-img"
                      @error="handleImageError($event)">
                    <img v-else 
                      src="./assets/images/perfil_cuadrado.svg" 
                      :alt="`Avatar de ${user.nombre || 'Usuario'}`"
                      class="user-avatar-img">
                  </div>
                  <div class="user-info">
                    <div class="user-name" 
                      @click="irAPerfil(user.id_usuario)"
                      style="cursor: pointer;">{{ user.nombre || 'Usuario' }}</div>
                    <div class="user-detail">{{ user.username }}</div>
                  </div>
                  <div class="user-count" :aria-label="`${user.total_likes} likes`">
                    {{ user.total_likes }}
                  </div>
                </div>
              </div>
            </article>

          </div>
        </div>

        <!-- TAB: CONTENIDO -->
        <div v-else-if="tabActivo === 'contenido'" 
          class="charts-section"
          id="contenido-panel"
          role="tabpanel"
          aria-labelledby="contenido-tab">
          
          <div v-if="loadingContenido || loadingDescubrimiento || loadingProfundidadScroll" class="loading" role="status" aria-live="polite">
            <p>Cargando datos de contenido</p>
          </div>

          <div v-else-if="contenidoData.length === 0 && 
                         !profundidadScroll &&
                         (!descubrimientoData.mejores_articulos || descubrimientoData.mejores_articulos.length === 0)" 
               class="empty-state"
               role="status">
            <p>No hay datos de contenido disponibles</p>
          </div>

          <div v-else class="charts-grid">

            <!-- Categorías Populares -->
            <article class="chart-card"
              v-if="descubrimientoData.mejores_categorias && descubrimientoData.mejores_categorias.length > 0">
              <div class="chart-header">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                  <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path>
                </svg>
                <h3>Categorías Populares</h3>
              </div>
              <p class="chart-subtitle">Tus categorías más leídas</p>

              <div class="bar-chart">
                <div class="bar-item" 
                  v-for="cat in descubrimientoData.mejores_categorias.slice(0, 5)" 
                  :key="cat.ID">
                  <div class="bar-label">
                    <span class="bar-label-text">
                      {{ cat.NOMBRE || 'Sin categoría' }}
                    </span>
                    <span class="bar-label-value" :aria-label="`${cat.total_vistas} vistas`">
                      {{ cat.total_vistas }}
                    </span>
                  </div>

                  <div class="bar-track"
                    role="progressbar" 
                    :aria-valuenow="calcularAnchoBarra(cat.total_vistas, descubrimientoData.mejores_categorias)"
                    aria-valuemin="0" 
                    aria-valuemax="100">
                    <div class="bar-fill" 
                      :style="{
                        width: calcularAnchoBarra(
                          cat.total_vistas,
                          descubrimientoData.mejores_categorias
                        ) + '%'
                      }">
                    </div>
                  </div>
                </div>
              </div>
            </article>

            <!-- Artículos Más Populares -->
            <article class="chart-card" v-if="descubrimientoData.mejores_articulos && descubrimientoData.mejores_articulos.length > 0">
              <div class="chart-header">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                  <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline>
                </svg>
                <h3>Artículos Más Populares</h3>
              </div>
              <p class="chart-subtitle">Tus posts con mejor rendimiento</p>

              <div class="completion-list">
                <div class="completion-item" 
                  v-for="articulo in descubrimientoData.mejores_articulos.slice(0, 5)"
                  :key="articulo.ID">
                  <span class="completion-item-text" 
                    @click="irAArticulo(articulo.ID)"
                    style="cursor: pointer;">{{ truncarTitulo(articulo.TITULO, 25) }}</span>
                  <span class="completion-item-percent" :aria-label="`${articulo.VISTAS} lecturas`">
                    {{ articulo.VISTAS }} lecturas
                  </span>
                </div>
              </div>
            </article>

            <!-- Tiempo de lectura por post -->
            <article class="chart-card" v-if="contenidoData.length > 0">
              <div class="chart-header">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                  <circle cx="12" cy="12" r="10"></circle>
                  <polyline points="12 6 12 12 16 14"></polyline>
                </svg>
                <h3>Tiempo de lectura por post</h3>
              </div>
              <p class="chart-subtitle">Minutos promedio que pasan leyendo tus publicaciones</p>

              <div class="bar-chart">
                <div class="bar-item" 
                  v-for="item in contenidoData.slice(0, 5)" 
                  :key="item.id_articulo">
                  <div class="bar-label">
                    <span class="bar-label-text" 
                      @click="irAArticulo(item.id_articulo)"
                      style="cursor: pointer;">{{ truncarTitulo(item.titulo, 30) }}</span>
                    <span class="bar-label-value" :aria-label="`${parseFloat(item.tiempo_lectura_promedio).toFixed(1)} minutos`">
                      {{ parseFloat(item.tiempo_lectura_promedio).toFixed(1) }} min
                    </span>
                  </div>
                  <div class="bar-track" role="progressbar" 
                    :aria-valuenow="calcularAnchoBarraLectura(item.tiempo_lectura_promedio)"
                    aria-valuemin="0" 
                    aria-valuemax="100">
                    <div class="bar-fill" 
                      :style="{ width: calcularAnchoBarraLectura(item.tiempo_lectura_promedio) + '%' }">
                    </div>
                  </div>
                </div>
              </div>
            </article>

            <!-- Tasa de finalización -->
            <article class="chart-card" v-if="contenidoData.length > 0">
              <div class="chart-header">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                  <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                  <polyline points="14 2 14 8 20 8"></polyline>
                  <line x1="16" y1="13" x2="8" y2="13"></line>
                  <line x1="16" y1="17" x2="8" y2="17"></line>
                  <polyline points="10 9 9 9 8 9"></polyline>
                </svg>
                <h3>Tasa de finalización</h3>
              </div>
              <p class="chart-subtitle">Porcentaje de lectores que completan tus posts</p>

              <div class="completion-list">
                <div class="completion-item" 
                  v-for="item in contenidoData.slice(0, 5)" 
                  :key="item.id_articulo">
                  <span class="completion-item-text" 
                    @click="irAArticulo(item.id_articulo)"
                    style="cursor: pointer;">{{ truncarTitulo(item.titulo, 25) }}</span>
                  <div class="completion-item-bar-container">
                    <div class="completion-item-bar-track" 
                      role="progressbar" 
                      :aria-valuenow="Math.round(item.tasa_finalizacion)"
                      aria-valuemin="0" 
                      aria-valuemax="100">
                      <div class="completion-item-bar-fill" 
                        :style="{ width: Math.round(item.tasa_finalizacion) + '%' }">
                      </div>
                    </div>
                  </div>
                  <span class="completion-item-percent" :aria-label="`${Math.round(item.tasa_finalizacion)} por ciento`">
                    {{ Math.round(item.tasa_finalizacion) }}%
                  </span>
                </div>
              </div>
            </article>

            <!-- Profundidad de scroll promedio -->
            <article class="chart-card chart-scroll-depth" v-if="profundidadScroll">
              <div class="chart-header">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                  <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                  <polyline points="14 2 14 8 20 8"></polyline>
                  <line x1="16" y1="13" x2="8" y2="13"></line>
                  <line x1="16" y1="17" x2="8" y2="17"></line>
                </svg>
                <h3>Profundidad de scroll promedio</h3>
              </div>
              <p class="chart-subtitle">Hasta dónde llegan tus lectores en cada post</p>

              <div class="scroll-depth-container">
                <div class="scroll-depth-chart">
                  <div class="scroll-bar-container">
                    <div class="scroll-bar-track">
                      <div class="scroll-bar-fill" 
                        :style="{ height: profundidadScroll.promedio_scroll + '%' }"
                        role="progressbar"
                        :aria-valuenow="profundidadScroll.promedio_scroll"
                        aria-valuemin="0"
                        aria-valuemax="100">
                        <span class="scroll-bar-percentage">{{ Math.round(profundidadScroll.promedio_scroll) }}%</span>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="scroll-depth-stats">
                  <div class="scroll-stat-header">
                    <div class="scroll-stat-icon"></div>
                    <h4>Promedio de scroll</h4>
                  </div>
                  <p class="scroll-stat-description">
                    Los lectores llegan al {{ Math.round(profundidadScroll.promedio_scroll) }}% del contenido
                  </p>
                  <ul class="scroll-stat-list">
                    <li class="scroll-stat-item">
                      <span class="scroll-stat-percentage">{{ Math.round(profundidadScroll.abandona_antes_tercio) }}%</span>
                      <span class="scroll-stat-text">abandona antes del primer tercio</span>
                    </li>
                    <li class="scroll-stat-item">
                      <span class="scroll-stat-percentage">{{ Math.round(profundidadScroll.llega_mitad) }}%</span>
                      <span class="scroll-stat-text">llega a la mitad del contenido</span>
                    </li>
                    <li class="scroll-stat-item">
                      <span class="scroll-stat-percentage">{{ Math.round(profundidadScroll.promedio_scroll) }}%</span>
                      <span class="scroll-stat-text">promedio de profundidad</span>
                    </li>
                    <li class="scroll-stat-item">
                      <span class="scroll-stat-percentage">{{ Math.round(profundidadScroll.completa_todo) }}%</span>
                      <span class="scroll-stat-text">completa todo el post</span>
                    </li>
                  </ul>
                </div>
              </div>
            </article>

            <!-- Lectores por género -->
            <article class="chart-card" v-if="audienciaPorSexo && audienciaPorSexo.length > 0">
              <div class="chart-header">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                  <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                  <circle cx="8.5" cy="7" r="4"></circle>
                  <line x1="17" y1="11" x2="23" y2="11"></line>
                </svg>
                <h3>Usuarios que más me leen</h3>
              </div>
              <p class="chart-subtitle">Distribución de lectores por género</p>

              <div class="pie-chart-container">
                <canvas id="lectoresPorSexoChart" 
                  role="img"
                  aria-label="Gráfica de pastel mostrando distribución de lectores por género">
                </canvas>
              </div>
            </article>

            <!-- Lectores por edad -->
            <article class="chart-card" v-if="audienciaPorEdad && audienciaPorEdad.length > 0">
              <div class="chart-header">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                  <circle cx="12" cy="12" r="10"></circle>
                  <polyline points="12 6 12 12 16 14"></polyline>
                </svg>
                <h3>Distribución por edad</h3>
              </div>
              <p class="chart-subtitle">Rangos de edad de tus lectores</p>

              <div class="pie-chart-container">
                <canvas id="lectoresPorEdadChart" 
                  role="img"
                  aria-label="Gráfica de pastel mostrando distribución de lectores por edad">
                </canvas>
              </div>
            </article>

            <!-- Audiencia Principal con gráfica de dona -->
            <article class="chart-card chart-audiencia" v-if="false">
              <div class="chart-header">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                  <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                  <circle cx="8.5" cy="7" r="4"></circle>
                  <line x1="17" y1="11" x2="23" y2="11"></line>
                </svg>
                <h3>Audiencia principal</h3>
              </div>
              <p class="chart-subtitle">Distribución demográfica de tus lectores</p>

              <div class="donut-chart-container">
                <canvas id="audienciaChart" 
                  width="200" 
                  height="200"
                  role="img"
                  aria-label="Gráfica de dona mostrando la distribución demográfica de la audiencia">
                </canvas>

                <div class="donut-legend" role="list" aria-label="Leyenda de la gráfica">
                  <div class="legend-item" 
                    v-for="(item, index) in audienciaChartData" 
                    :key="index"
                    role="listitem">
                    <span class="legend-color" 
                      :style="{ backgroundColor: item.color }"
                      :aria-label="`Color de ${item.label}`">
                    </span>
                    <span class="legend-label">{{ item.label }}</span>
                    <span class="legend-value">{{ item.percentage }}%</span>
                  </div>
                </div>
              </div>
            </article>

          </div>
        </div>

        <!-- TAB: DESCUBRIMIENTO -->
        <div v-else-if="tabActivo === 'descubrimiento'" 
          class="charts-section"
          id="descubrimiento-panel"
          role="tabpanel"
          aria-labelledby="descubrimiento-tab">
          
          <div class="empty-state" role="status">
            <p>No hay datos de descubrimiento disponibles</p>
          </div>

        </div>

        <!-- TAB: ACTIVIDAD -->
        <div v-else-if="tabActivo === 'actividad'" 
          class="charts-section"
          id="actividad-panel"
          role="tabpanel"
          aria-labelledby="actividad-tab">
          
          <div v-if="loadingActividad" class="loading" role="status" aria-live="polite">
            <p>Cargando tu actividad</p>
          </div>

          <div v-else-if="!actividadData" class="empty-state" role="status">
            <p>No hay datos de actividad disponibles</p>
          </div>

          <div v-else class="stats-grid">

            <!-- Comentarios realizados -->
            <div class="stat-card">
              <div class="stat-card-header">
                <h3>Comentarios que has dejado</h3>
              </div>
              <div class="stat-value" aria-label="Comentarios realizados">
                {{ actividadData.comentarios }}
              </div>
            </div>

            <!-- Likes dados -->
            <div class="stat-card">
              <div class="stat-card-header">
                <h3>Likes dados</h3>
              </div>
              <div class="stat-value" aria-label="Total de likes dados">
                {{ actividadData.likes }}
              </div>
            </div>

            <!-- Bloguis leídos completamente -->
            <div class="stat-card">
              <div class="stat-card-header">
                <h3>Total de Bloguis leídos</h3>
              </div>
              <div class="stat-value" aria-label="Bloguis leídos completamente">
                {{ actividadData.bloguis_leidos }}
              </div>
            </div>

          </div>
        </div>

        <!-- Sin datos -->
        <div v-if="!loadingKpis && !kpis" class="empty-state" role="status">
          <p>No se encontraron estadísticas.</p>
        </div>

      </div>
    </section>
  </div>
</main>