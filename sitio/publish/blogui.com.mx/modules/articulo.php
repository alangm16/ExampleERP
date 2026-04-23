<style>
    [v-cloak] {
        display: none !important;
    }

    .fondo-blanco .menu-lateral ul li .option-icon svg {
        fill: #363636 !important;
    }

    .articles.horizontal .resume-article {
        margin: 10px;
    }

    .categoria-badge-container {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 10px;
        margin-bottom: 2rem;
    }

    .categoria-badge {
        background-color: #f1887e !important;
        border: none !important;
        font-size: 14px;
        padding: 3px 10px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        font-weight: 400;
    }

    .categoria-badge span {
        color: #363636 !important;
        text-align: center;
        display: block;
        width: 100%;
    }

    .article__header .categoria-badge span{
        font-size: 12px !important;
        line-height: 16px !important;
        font-weight: 600 !important;
    }

    .categoria-badge:hover {
        opacity: 0.8 !important;
    }

    .categoria-badge:hover span {
        color: #000000 !important;
    }

    .menores-badge{
        background-color: #DC2626 !important;
    }

    .menores-badge span{
        color: #ffffff !important;
    }

    .menores-badge:hover span{
        color: #ffffff !important;
    }
    

    .pink-article .menores-badge span{
        color: #ffffff !important;
    }
    
    .pink-article .menores-badge:hover span{
        color: #ffffff !important;
    }

    .article__header, .article__header p {
        text-align: center !important;
    }

    .article__header h5{
        font-family: Playfair Display, ui-serif, Georgia, Cambria, Times New Roman, Times, serif !important;
        font-size: 60px !important;
        font-weight: 300 !important;
        line-height: 60px !important;
        margin-bottom: 1rem !important;
    }

    .article__header h5, .user_name a, .info-item{
        color: #363636 !important;
    }

    .article__header, .user_name span, .user_biografia{
        color: #737373 !important;
    }

     .article__header p, .article__header span, .user-info__right p, .user-info__right span, .user_name, .info-item{
        font-family: Inter, ui-sans-serif, system-ui, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji" !important;
    }

    #descripcionArticulo{
        margin-top: 0px !important;
        margin-bottom: 2rem !important;
    }

    .article__header p{
        font-weight: 200 !important;
        line-height: 28px !important;
        font-size: 20px !important;
    }

    .article__header span{
        font-weight: 400 !important;
        line-height: 20px !important;
        font-size: 14px !important;
    }

    .user-info__right p, .user-info__right span{
        font-weight: 400 !important;
        line-height: 24px !important;
        font-size: 16px !important;
    }

    .user-info__left {
        margin-bottom: auto;
    }

    .user_name{
        text-align: start !important;
        font-weight: 500 !important;
        line-height: 24px !important;
        font-size: 16px !important;
    }

    .user-info{
        justify-content: center !important;
        text-align: center !important;
        margin-bottom: 16px !important;
        padding-bottom: 2rem !important;
        border-bottom: 1px solid #59595980;
    }

    .user-info__right {
        width: auto !important;
        flex-grow: 0 !important;
        max-width: 500px;
    }

    .user-info__right2 {
        margin-left: 5px;
        padding-left: 0px;
        justify-content: center !important;
        min-width: auto !important;
    }

    .user_biografia{
        margin: 0px !important;
        text-align: center !important;
        word-break: keep-all;
        overflow-wrap: normal;
        white-space: normal;
        text-wrap: balance;
    }

    .image-input{
        margin-bottom: 0px !important;
    }

    .info-item{
        width: auto !important;
        height: 36px !important;
        font-weight: 500 !important;
        margin-left: 19px !important;
        line-height: 20px !important;
        font-size: 14px !important;
        background-color: var(--bg-primary) !important;
        border: 1px solid #d9d9d9 !important;
        border-radius: calc(.5rem - 2px) !important;
        padding: 0px 12px !important;
    }

    .info-item:hover{
        background-color: #F1928D !important;
    }

    .iconos-responsive{
        color: #000000 !important;
        display: flex !important;
    }

    .dark .article__header h5{
        color: #f9fafb !important;
    }

    .dark .user_name a{
        color: #f9fafb !important;
    }

    .dark .article__header p, .dark .article__header span, .dark .user-info__right p, .dark .user-info__right span{
        color: #bbc8dd !important;
    }

    .dark .info-item{
        background-color: #333333 !important;
        border: 1px solid #565656 !important;
        color: #ffffff !important;
    }

    .dark .info-item:hover{
        background-color: #F1928D !important;
        color: #000000 !important;
    }

    /* Forzar tamaño de todos los iconos del footer */
    .article__separator-icons svg {
        width: 20px !important;
        height: 20px !important;
    }

    .article__separator-icons .iconos-responsive svg path,
    .article__separator-icons .share-icon svg path,
    .article__separator-icons .edit-container svg path,
    .article__separator-icons .lucide-time svg path,
    .article__separator-icons .lucide-view svg path {
        stroke: currentColor !important;
        fill: none !important;
    }

    .article__separator-icons .liked svg path,
    .article__separator-icons .saved svg path {
        fill: #f1928d !important;
        stroke: #f1928d !important;
    }

    .dark .article__separator-icons .liked svg *,
    .dark .article__separator-icons .saved svg * {
        fill: #ffffff !important;
        stroke: #ffffff !important;
    }

    .article__separator-icons .iconos-responsive,
    .article__separator-icons .iconos-responsive svg,
    .article__separator-icons .iconos-responsive svg *{
        fill: none !important;
        stroke: #ffffff !important;
        color: #ffffff !important;
    }

    .dark .article__separator-icons .iconos-responsive,
    .dark .article__separator-icons .iconos-responsive svg,
    .dark .article__separator-icons .iconos-responsive svg *{
        fill: none !important;
        stroke: currentColor !important;
        color: #ffffff !important;
    }

    .dark .article__separator-icons .liked svg *,
    .dark .article__separator-icons .saved svg * {
        fill: #F1928D !important;
        stroke: #F1928D !important;
    }

    .article__separator-icons .footer-text,
    .article__separator-icons .likes-text,
    .article__separator-icons #palabra-min {
        color: #ffffff !important;
    }

    .dark .article__separator-icons .footer-text,
    .dark .article__separator-icons .likes-text,
    .dark .article__separator-icons #palabra-min {
        color: #ffffff !important;
    }

    .article__separator-icons .share-icon svg {
        width: 20px !important;
        height: 20px !important;
    }

    .article__separator-icons .share-icon svg {
        color: #000000 !important;
    }

    .article__separator-icons .share-icon svg path {
        stroke: currentColor !important;
        fill: none !important;
    }

    .dark .article__separator-icons .share-icon svg {
        color: #ffffff !important;
    }

    .dark .article__separator-icons .share-icon svg path {
        stroke: currentColor !important;
        fill: none !important;
    }

    .iconos-responsive{
        color: #000000 !important;
        display: flex !important;
    }

    .dark .iconos-responsive{
        color: #ffffff !important;
    }

    .article__separator-icons .iconos-responsive svg,
    .article__separator-icons .iconos-responsive svg path,
    .article__separator-icons .share-icon svg,
    .article__separator-icons .share-icon svg path,
    .article__separator-icons .edit-container svg,
    .article__separator-icons .edit-container svg path,
    .article__separator-icons .lucide-time svg,
    .article__separator-icons .lucide-time svg path,
    .article__separator-icons .lucide-view svg,
    .article__separator-icons .lucide-view svg path {
        color: #ffffff !important;
        stroke: #ffffff !important;
        fill: none !important;
    }



    .article__separator-icons #palabra-min {
        color: #ffffff !important;
    }

    .footer-text{
        color: #ffffff !important;
    }

    .modal-content svg,
    .modal-content h2 svg {
        width: 16px !important;
        height: 16px !important;
    }

    .article__separator-icons .lucide-time,
    .article__separator-icons .lucide-view {
        color: #ffffff !important;
    }

    .article__separator-icons .lucide-time svg,
    .article__separator-icons .lucide-view svg {
        color: #ffffff !important;
        stroke: #ffffff !important;
    }

    .article__separator-icons .lucide-time svg path,
    .article__separator-icons .lucide-view svg path {
        stroke: #ffffff !important;
        fill: none !important;
    }

    .article__separator-icons .liked {
        fill: #F1928D !important;
        stroke: #F1928D !important;
    }

    .article__separator-icons .saved {
        fill: #F1928D !important;
        stroke: #F1928D !important;
    }

    .dark .article__separator-icons .saved {
        fill: #F1928D !important;
        stroke: #F1928D !important;
    }

    .dark .article__separator-icons .saved svg,
    .dark .article__separator-icons .saved svg path,
    .dark .article__separator-icons .saved svg * {
        fill: #F1928D !important;
        stroke: #F1928D !important;
    }

    .article__separator-icons .liked:hover {
        fill: #ffffff !important;
        stroke: #ffffff !important;
    }

    .article__separator-icons .saved:hover {
        fill: #ffffff !important;
        stroke: #ffffff !important;
    }

    .article__separator-icons .iconos-responsive:hover,
    .article__separator-icons .iconos-responsive:hover svg,
    .article__separator-icons .iconos-responsive:hover path,
    .article__separator-icons .iconos-responsive:hover svg * {
        color: #F1928D !important;
        fill: #F1928D !important;
        stroke: #F1928D !important;
    }

    .article__separator-icons .lucide-comment:hover,
    .article__separator-icons .lucide-comment:hover path {
        fill: #F1928D !important;
        stroke: #F1928D !important;
    }

    .article__separator-icons .iconos-responsive:hover .lucide-comment,
    .article__separator-icons .iconos-responsive:hover .lucide-comment path {
        fill: #F1928D !important;
        stroke: #F1928D !important;
    }

    .dark .article__separator-icons .iconos-responsive:hover .lucide-comment,
    .dark .article__separator-icons .iconos-responsive:hover .lucide-comment path {
        fill: #F1928D !important;
        stroke: #F1928D !important;
    }

    .article__separator-icons .iconos-responsive:hover .lucide-comment svg,
    .article__separator-icons .iconos-responsive:hover .lucide-comment svg * {
        fill: #F1928D !important;
        stroke: #F1928D !important;
    }

    .article__separator-icons .iconos-responsive:hover .pencil-icon *{
        fill: #f1928d !important;
        stroke: #ffffff !important;
    }

    .article__separator-icons .liked,
    .article__separator-icons .liked svg,
    .article__separator-icons .liked svg path,
    .article__separator-icons .liked svg *,
    .article__separator-icons .saved,
    .article__separator-icons .saved svg,
    .article__separator-icons .saved svg path,
    .article__separator-icons .saved svg * {
        color: #F1928D !important;
        fill: #F1928D !important;
        stroke: #F1928D !important;
    }

    .article__separator-icons .liked:hover,
    .article__separator-icons .liked:hover svg,
    .article__separator-icons .liked:hover svg path,
    .article__separator-icons .liked:hover svg *,
    .article__separator-icons .saved:hover,
    .article__separator-icons .saved:hover svg,
    .article__separator-icons .saved:hover svg path,
    .article__separator-icons .saved:hover svg * {
        color: #ffffff !important;
        fill: #ffffff !important;
        stroke: #ffffff !important;
    }

    .footer-text {
        font-family: Inter, ui-sans-serif, system-ui, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji" !important;
        font-size: 14px !important;
        font-weight: 500 !important;
        line-height: 20px !important;
        color: #000000 !important;
    }

    .article_color{
        background-color: #4b55634d !important;
    }

    .dark .footer-text {
        color: #ffffff !important;
    }

    .article__separator-icons .iconos-responsive:hover .lucide-upload *{
        color: #f1928d !important;
        fill: none !important;
        stroke: #f1928d !important;
    }

    #palabra-min {
        font-family: Inter, ui-sans-serif, system-ui, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji" !important;
        font-size: 12px !important;
        font-weight: 400 !important;
        line-height: 16px !important;
        color: #000000 !important;
        opacity: .8;
    }

    .dark #palabra-min {
        color: #ffffff !important;
    }

    .article__separator-icons .footer-text,
    .article__separator-icons .likes-text,
    .article__separator-icons #palabra-min {
        font-style: normal !important;
    }

    .likes-text {
        font-family: Inter, ui-sans-serif, system-ui, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji" !important;
        font-size: 14px !important;
        font-weight: 500 !important;
        line-height: 20px !important;
        color: #000000 !important;
        font-style: normal !important;
        cursor: pointer !important;
    }

    .dark .likes-text {
        color: #ffffff !important;
    }

    .dark .categoria-badge {
        background-color: #F1928D;
        color: #ffffff;
    }

    .dark .categoria-badge span {
        font-size: 12px !important;
        line-height: 16px !important;
        font-weight: 600 !important;
        color: #ffffff !important;
    }

    @media only screen and (min-width: 300px) and (max-width: 884px) {
        .articulo-report-modal label {
            font-size: 14px;
        }

        .articulo-report-modal button {
            font-size: 14px;
        }
    }

    .container-fecha-editar {
        position: absolute;
        top: 0;
        right: 0;
        width: 330px; 
    }

    .comentario-objetivo-resaltado::before {
    content: "";
    position: absolute;
    left: -10px;
    top: 0;
    bottom: 0;
    width: 3px;
    background: #F1928D;
    }

    .font-tinos {
        text-decoration: none;
    }

    .author-article img {
        width: 25.95px !important;
        height: 25.95px !important;
    }

    .titulo-article {
        margin-bottom: -10px;
    }

    .tags a {
        font-size: 15.81px !important;
    }

    .card-button-pop {
        font-size: 13.81px !important;
        top: -10px;
    }

    .swal2-custom-title {
        color: #ffffff !important;
    }

    .swal2-custom-content {
        color: #ffffff !important;
    }

    .swal2-custom-text {
        color: #ffffff !important;
        /* Forzar el texto blanco */
    }

    .etiqueta-no-verificado {
        background-color: #c3c3c3 !important;
        color: #000000 !important;
        border: 1px solid #F1928D;
        border-radius: 12px;
        padding: 2px 8px;
        font-size: 10px !important;
        font-weight: 500;
        margin-left: 4px;
        vertical-align: middle;
        white-space: nowrap;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .dark .etiqueta-no-verificado {
        background-color: #3d3838 !important;
    }

    .fallback-modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.85);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 10000;
        animation: fadeIn 0.3s ease-in-out;
    }

    .dark .fallback-modal-overlay {
        background: rgba(0, 0, 0, 0.92);
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
        }
        to {
            opacity: 1;
        }
    }

    .fallback-modal-content {
        text-align: center;
        padding: 3rem 2rem;
        max-width: 600px;
        width: 90%;
        animation: slideUp 0.4s ease-out;
    }

    @keyframes slideUp {
        from {
            transform: translateY(30px);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    .fallback-modal-icon {
        display: flex;
        justify-content: center;
        margin-bottom: 1.5rem;
        color: #F1928D;
    }

    .fallback-modal-icon svg {
        width: 32px;
        height: 32px;
        opacity: 0.8;
    }

    .fallback-modal-title {
        font-family: 'Playfair Display', ui-serif, Georgia, Cambria, 'Times New Roman', Times, serif;
        font-size: 50px;
        font-weight: 300;
        line-height: 1.1;
        margin-bottom: 2.5rem;
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .fallback-modal-title-line1 {
        color: #ffffff;
        font-size: 50px;
    }

    .fallback-modal-title-line2 {
        background: linear-gradient(135deg, #F1928D 0%, #E87979 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        font-size: 50px;
    }

    .dark .fallback-modal-title-line1 {
        color: #F2EFE6;
        font-size: 50px;
    }

    .fallback-modal-description {
        font-family: 'Inter', ui-sans-serif, system-ui, sans-serif;
        font-size: 0.95rem;
        line-height: 1.6;
        color: #B5B5B5;
        margin-bottom: 2rem;
    }

    .dark .fallback-modal-description {
        color: #BFBFBF;
    }

    .fallback-modal-actions {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 1rem;
    }

    .fallback-modal-btn-primary {
        background: linear-gradient(135deg, #F1928D 0%, #E87979 100%);
        color: #ffffff;
        border: none;
        padding: 0.75rem 1.5rem;
        border-radius: 10px;
        font-size: 0.9rem;
        font-weight: 600;
        font-family: 'Inter', ui-sans-serif, system-ui, sans-serif;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 0.6rem;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(241, 146, 141, 0.3);
    }

    .fallback-modal-btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(241, 146, 141, 0.4);
    }

    .fallback-modal-btn-primary:active {
        transform: translateY(0);
    }

    .fallback-modal-btn-primary svg {
        width: 18px;
        height: 18px;
    }

    .fallback-modal-link {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: #B5B5B5;
        font-family: 'Inter', ui-sans-serif, system-ui, sans-serif;
        font-size: 0.85rem;
        text-decoration: none;
        cursor: pointer;
        transition: color 0.3s ease;
    }

    .fallback-modal-link:hover {
        color: #F1928D;
    }

    .dark .fallback-modal-link {
        color: #BFBFBF;
    }

    .dark .fallback-modal-link:hover {
        color: #E87979;
    }

    .fallback-modal-link svg {
        width: 16px;
        height: 16px;
    }

    @media (max-width: 768px) {
        .fallback-modal-title {
            font-size: 48px;
        }

        .fallback-modal-description {
            font-size: 0.875rem;
        }

        .fallback-modal-btn-primary {
            padding: 0.7rem 1.25rem;
            font-size: 0.85rem;
        }

        .fallback-modal-link {
            font-size: 0.8rem;
        }
    }

    @media (max-width: 480px) {
        .fallback-modal-title {
            font-size: 36px;
        }
    }

    .article p {
        margin-top: 10px;
        margin-bottom: 10px;
    }

    .article h1,
    .article h2,
    .article h3,
    .article h4,
    .article h5,
    .article h6 {
        margin-top: 20px;
        margin-bottom: 20px;
    }

    .pink-article {
        background-color: #E2988F !important;
        color: #000000 !important;
    }

    .pink-article .article h1,
    .pink-article .article h2,
    .pink-article .article h3,
    .pink-article .article h4,
    .pink-article .article h5,
    .pink-article .article h6 {
        color: #000000 !important;
    }

    .pink-article .article p, .pink-article .article li, .pink-article .article span {
        color: #000000 !important;
    }

    .pink-article .article a {
        color: #000000 !important;
    }

    .pink-article .contenido a strong {
        color: #ffffff !important;
    }

    .pink-article .comentario-objetivo-resaltado::before {
        background: #ffffff !important;
    }

    .pink-article .comentario-objetivo-resaltado {
        border-color: #ffffff !important;
    }

    .pink-article .author-article {
        color: #000000 !important;
    }

    .pink-article .tags a {
        color: #000000 !important;
    }

    .pink-article .card-button-pop {
        color: #000000 !important;
    }

    .pink-article .menu-lateral ul li .option-icon svg * {
        fill: #000000 !important;
        stroke: #000000 !important;
    }

    .pink-article .menu-lateral ul li a:hover .menu-icon * {
        fill: #ffffff !important;
        stroke: #ffffff !important;
    }

    .pink-article .menu-lateral ul li #homeMenu .menu-icon path {
        fill: #000000 !important;
        stroke: #000000 !important;
    }

    .pink-article .menu-lateral ul li #homeMenu .menu-icon polyline {
        fill: #000000 !important;
        stroke: #E2988F !important;
    }

    .pink-article .menu-lateral ul li #homeMenu:hover .menu-icon path {
        fill: #ffffff !important;
        stroke: #ffffff !important;
    }

    .pink-article .menu-lateral ul li #homeMenu:hover .menu-icon polyline {
        fill: #ffffff !important;
        stroke: #E2988F !important;
    }


    .pink-article .info-item {
        color: #ffffff !important;
        border: 2px solid #ffffff !important;
        background-color: #e6787a !important;
    }

    .pink-article .info-item:hover {
        background-color: #ffffff !important;
        color: #e6787a !important;
        border: 2px solid #e6787a !important;
    }

    .pink-article .btn-siguiente-blogui {
        border: 2px solid #ffffff !important;
    }


    .pink-article .menu-lateral ul li a:hover::after {
        background-color: #ffffff !important;
    }

    .pink-article .article__separator-icons .modal-content svg * {
        fill: #f1928d !important;
        stroke: #f1928d !important;
    }

    .pink-article .usuario-actions svg * {
        fill: #f1928d !important;
        stroke: none !important;
    }

    .pink-article .categoria-badge {
        background-color: #ffffff !important;
        border: 1px solid #ffffff !important;
    }

    .pink-article .categoria-badge:hover {
        color: #000000 !important;
    }

    .pink-article .categoria-badge:hover span {
        color: #000000 !important;
    }

    .pink-article .tag {
        background-color: #ffffff !important;
        color: #e6787a !important;
    }

    .pink-article .tag:hover {
        background-color: #e6787a !important;
        color: #ffffff !important;
    }

    .pink-article .categoria-badge span {
        color: #F1928D !important;
    }

    .pink-article .menores-badge{
        background-color: #DC2626 !important;
    }

    .pink-article .menores-badge span{
        color: #ffffff !important;
    }

    .pink-article #contenidoArticulo a {
        color: #ffffff !important;
    }

    .pink-article .article_color {
        background-color: #ffffff !important;
    }

    .pink-article .insignia-verificado circle {
        fill: #ffffff !important;
    }

    .pink-article .insignia-verificado text {
        fill: #F2928E !important;
    }

    /* Mejorar iconos solo en artículos rosados */
    .pink-article .article__separator-icons svg {
        overflow: visible !important;
    }
    
    .pink-article .iconos-responsive svg *{
        fill: none !important;
        stroke: #333333 !important;
        overflow: visible !important;
    }
    
    .pink-article a.like-icon svg {
        overflow: visible !important;
    }

    .pink-article .article__separator-icons svg path,
    .pink-article .article__separator-icons svg{
        fill: none !important;
        stroke: #333333 !important;
    }

    .pink-article .article__separator-icons svg use{
        fill: none !important;
        stroke: #333333 !important;
    }

    .pink-article .article__separator-icons .share-icon *{
        fill: none !important;
        stroke: #333333 !important;
    }

    .pink-article .article__separator-icons svg .pencil-icon{
        fill: #333333 !important;
        stroke: #333333 !important;
    }

    .pink-article .article__separator-icons .iconos-responsive:hover,
    .pink-article .article__separator-icons .iconos-responsive:hover svg,
    .pink-article .article__separator-icons .iconos-responsive:hover path,
    .pink-article .article__separator-icons .iconos-responsive:hover svg * {
        color: #F1928D !important;
        fill: #F1928D !important;
        stroke: #333333 !important;
    }

    .pink-article .iconos-responsive.saved:hover svg *,
    .pink-article .iconos-responsive:hover .pencil-icon *,
    .pink-article .iconos-responsive:hover .lucide-bookmark *{
        stroke: #333333 !important;
        fill: #f1928d !important;
    }

    .pink-article .articulo-dropdown-toggle {
        border: 1px solid rgba(0, 0, 0, 0.15) !important;
        background: rgba(255, 255, 255, 0.6) !important;
        color: #333333 !important;
    }

    .pink-article .articulo-dropdown-toggle:hover,
    .pink-article .articulo-dropdown-toggle:focus-visible,
    .pink-article .articulo-dropdown-toggle[aria-expanded="true"],
    .pink-article .light .articulo-dropdown-toggle:hover,
    .pink-article .light .articulo-dropdown-toggle:focus-visible,
    .pink-article .light .articulo-dropdown-toggle[aria-expanded="true"],
    .light .pink-article .articulo-dropdown-toggle:hover,
    .light .pink-article .articulo-dropdown-toggle:focus-visible,
    .light .pink-article .articulo-dropdown-toggle[aria-expanded="true"],
    body:not(.dark) .pink-article .articulo-dropdown-toggle:hover,
    body:not(.dark) .pink-article .articulo-dropdown-toggle:focus-visible,
    body:not(.dark) .pink-article .articulo-dropdown-toggle[aria-expanded="true"] {
        border-color: rgba(241, 146, 141, 0.6) !important;
        background: rgba(241, 146, 141, 0.18) !important;
        color: #333333 !important;
    }

    .pink-article .articulo-dropdown-toggle:hover svg,
    .pink-article .articulo-dropdown-toggle:hover svg *,
    .pink-article .articulo-dropdown-toggle:hover svg path,
    .pink-article .articulo-dropdown-toggle:hover svg circle,
    .pink-article .articulo-dropdown-toggle:focus-visible svg,
    .pink-article .articulo-dropdown-toggle:focus-visible svg *,
    .pink-article .articulo-dropdown-toggle:focus-visible svg path,
    .pink-article .articulo-dropdown-toggle:focus-visible svg circle,
    .pink-article .articulo-dropdown-toggle[aria-expanded="true"] svg,
    .pink-article .articulo-dropdown-toggle[aria-expanded="true"] svg *,
    .pink-article .articulo-dropdown-toggle[aria-expanded="true"] svg path,
    .pink-article .articulo-dropdown-toggle[aria-expanded="true"] svg circle {
        fill: currentColor !important;
        stroke: none !important;
    }

    .dark .pink-article .articulo-dropdown-toggle:hover svg,
    .dark .pink-article .articulo-dropdown-toggle:hover svg *,
    .dark .pink-article .articulo-dropdown-toggle:hover svg path,
    .dark .pink-article .articulo-dropdown-toggle:hover svg circle,
    .dark .pink-article .articulo-dropdown-toggle:focus-visible svg,
    .dark .pink-article .articulo-dropdown-toggle:focus-visible svg *,
    .dark .pink-article .articulo-dropdown-toggle:focus-visible svg path,
    .dark .pink-article .articulo-dropdown-toggle:focus-visible svg circle,
    .dark .pink-article .articulo-dropdown-toggle[aria-expanded="true"] svg,
    .dark .pink-article .articulo-dropdown-toggle[aria-expanded="true"] svg *,
    .dark .pink-article .articulo-dropdown-toggle[aria-expanded="true"] svg path,
    .dark .pink-article .articulo-dropdown-toggle[aria-expanded="true"] svg circle {
        fill: currentColor !important;
        stroke: none !important;
    }

    .pink-article .article__separator-icons .iconos-responsive:hover .lucide-upload * {
        color: #f1928d !important;
        fill: none !important;
        stroke: #f1928d !important;
    }

    .dark .pink-article .article__separator-icons .iconos-responsive:hover .lucide-upload * {
        color: #f1928d !important;
        fill: none !important;
        stroke: #f1928d !important;
    }

    .pink-article .article__separator-icons .liked svg path,
    .pink-article .article__separator-icons .saved svg path,
    .pink-article .iconos-responsive .liked *,
    .pink-article .iconos-responsive .saved *{
        fill: #F1928D !important;
        stroke: #F1928D !important;
    }

    .pink-article .article__separator-icons .report-icon path{
        fill: #333333 !important;
    }

    /* Estilos para dropdown de 3 puntos - ARTICULO */
    .articulo-dropdown-toggle {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        width: 40px !important;
        height: 40px !important;
        border-radius: 50% !important;
        border: 1px solid rgba(255, 255, 255, 0.22) !important;
        background: rgba(17, 18, 26, 0.45) !important;
        color: #f5f5f7 !important;
        cursor: pointer !important;
        transition: border-color 0.2s ease, background 0.2s ease, color 0.2s ease, transform 0.2s ease !important;
        position: relative !important;
        padding: 0 !important;
    }

    .articulo-dropdown-menu {
        position: absolute !important;
        top: calc(100% + 8px) !important;
        right: 0 !important;
        background: #ffffff !important;
        border: 1px solid #e5e7eb !important;
        border-radius: 12px !important;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04) !important;
        min-width: 140px !important;
        padding: 10px !important;
        display: flex !important;
        flex-direction: column !important;
        gap: 4px !important;
        z-index: 1;
        margin-top: 0 !important;
        animation: fadeInUp 0.2s ease-out !important;
        visibility: visible !important;
        opacity: 1 !important;
        overflow: hidden !important;
    }

    .dark .articulo-dropdown-menu {
        background: rgba(20, 20, 24, 0.94) !important;
        border: 1px solid rgba(255, 255, 255, 0.08) !important;
        border-radius: 14px !important;
        box-shadow: 0 18px 40px rgba(0, 0, 0, 0.45) !important;
    }

    .pink-article .articulo-dropdown-menu,
    .dark .pink-article .articulo-dropdown-menu {
        background: #ffffff !important;
        border: 1px solid #e5e7eb !important;
        border-radius: 12px !important;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04) !important;
    }

    .light .articulo-dropdown-toggle, 
    body:not(.dark) .articulo-dropdown-toggle {
        border: 1px solid rgba(0, 0, 0, 0.2) !important;
        background: rgba(169, 169, 169, 1) !important;
        color: #ffffff !important;
    }

    .pink-article .light .articulo-dropdown-toggle,
    .pink-article body:not(.dark) .articulo-dropdown-toggle,
    .light .pink-article .articulo-dropdown-toggle,
    body:not(.dark) .pink-article .articulo-dropdown-toggle {
        border: 1px solid rgba(0, 0, 0, 0.15) !important;
        background: rgba(255, 255, 255, 0.6) !important;
        color: #333333 !important;
    }

    .articulo-dropdown-toggle:hover,
    .articulo-dropdown-toggle:focus-visible,
    .articulo-dropdown-toggle[aria-expanded="true"] {
        border-color: rgba(245, 125, 118, 0.6) !important;
        background: rgba(245, 125, 118, 0.18) !important;
        color: #ffffff !important;
        outline: none !important;
    }

    .light .articulo-dropdown-toggle:hover,
    .light .articulo-dropdown-toggle:focus-visible,
    body:not(.dark) .articulo-dropdown-toggle:hover,
    body:not(.dark) .articulo-dropdown-toggle:focus-visible {
        border-color: rgba(241, 146, 141, 0.6) !important;
        background: rgba(241, 146, 141, 0.18) !important;
        color: #ffffff !important;
    }

    .articulo-dropdown-toggle svg {
        fill: currentColor !important;
        width: 20px !important;
        height: 20px !important;
    }

    .dark .articulo-dropdown-toggle svg {
        fill: currentColor !important;
    }

    .articulo-dropdown-toggle:hover svg,
    .articulo-dropdown-toggle:focus-visible svg {
        fill: currentColor !important;
    }

    /* Estilos para modo dark y responsive */
    .dark .articulo-dropdown-toggle .fa-ellipsis-h {
        color: currentColor !important;
    }

    .dark .articulo-dropdown-toggle:hover svg {
        fill: currentColor !important;
    }

    .articulo-dropdown-item {
        color: #000 !important;
    }

    .articulo-report-textarea::placeholder {
        color: #999999 !important;
    }

    .dark .articulo-report-textarea::placeholder {
        color: #666666 !important;
    }

    .iconos-responsive svg *{
        color: #ffffff !important; 
        stroke: #ffffff !important;
        fill: none !important;
    }

    .iconos-responsive .lucide-upload *{
        color: #ffffff !important;
        fill: none !important;
        stroke: #ffffff!important
    }

    .iconos-responsive:hover .lucide-upload *{
        color: #f1928d !important;
        fill: none !important;
        stroke: #f1928d !important;
    }

    .pink-article .menu-lateral ul li #guardadosMenu .menu-icon path{
    fill: #000000 !important;
    stroke: #E2988F !important;
    }

    .pink-article .menu-lateral ul li #guardadosMenu .menu-icon polyline{
    fill: #000000 !important;
    stroke: #E2988F !important;
    }

    .dark .pink-article .menu-lateral ul li #guardadosMenu .menu-icon path{
        fill: #000000 !important;
        stroke: #E2988F !important;
    }

    .dark .pink-article .menu-lateral ul li #guardadosMenu .menu-icon polyline{
        fill: #000000 !important;
        stroke: #E2988F !important;
    }

    .pink-article .menu-lateral ul li #guardadosMenu:hover .menu-icon path{
    fill: #ffffff !important;
    stroke: #E2988F !important;
    }

    .dark .pink-article .menu-lateral ul li #guardadosMenu:hover .menu-icon path{
    fill: #ffffff !important;
    stroke: #E2988F !important;
    }

    .pink-article .menu-lateral ul li #guardadosMenu:hover .menu-icon polyline{
    fill: #ffffff !important;
    stroke: #E2988F !important;
    }

    .dark .pink-article .menu-lateral ul li #guardadosMenu:hover .menu-icon polyline{
    fill: #ffffff !important;
    stroke: #E2988F !important;
    }

    /* ESTILOS PARA MÓVILES - ESPACIADO CONSISTENTE EN BARRAS */
    @media (max-width: 768px) {
        .article__separator-icons {
            display: flex;
            align-items: center;
            gap: 0 !important;
            justify-content: space-between;
            padding: 0 8px;
        }

        .separator-icon {
            display: flex !important;
            align-items: center !important;
            gap: 8px !important;
            flex-wrap: nowrap !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        .separator-icon .icon {
            margin: 0 !important;
            padding: 0 !important;
            display: flex !important;
            align-items: center !important;
            gap: 4px !important;
        }

        /* Espaciado consistente para todos los elementos de iconos */
        .article__separator-icons .iconos-responsive,
        .article__separator-icons .share-icon,
        .article__separator-icons .articulo-dropdown-container,
        .article__separator-icons .likes-container {
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            margin: 0 !important;
            padding: 0 !important;
            gap: 4px !important;
        }

        .article__separator-icons .likes-container a {
            gap: 2px !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        /* Ajustes para comentarios */
        .article__separator-icons #coment {
            margin-left: 0px !important;
            gap: 2px !important;
        }

        /* Espaciado para iconos de tiempo y vistas */
        .article__separator-icons .social-icons {
            display: flex !important;
            align-items: center !important;
            gap: 8px !important;
        }

        .article__separator-icons .social-icons a {
            display: flex !important;
            align-items: center !important;
            gap: 2px !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        /* Asegurar que todos los textos tengan el mismo espaciado */
        .footer-text,
        .likes-text,
        #palabra-min {
            margin: 0 !important;
            padding: 0 !important;
            line-height: 1 !important;
        }

        /* Iconos con tamaño consistente */
        .article__separator-icons svg {
            width: 20px !important;
            height: 20px !important;
            flex-shrink: 0;
        }

        /* Estilos para íconos bookmark y share en tema normal */
        .article__separator-icons .lucide-bookmark svg,
        .article__separator-icons .lucide-upload svg {
            stroke: #363636 !important;
        }

        .dark .article__separator-icons .lucide-bookmark svg,
        .dark .article__separator-icons .lucide-upload svg {
            stroke: #ffffff !important;
        }
        
        .articulo-dropdown-toggle {
            width: 34px !important;
            height: 34px !important;
        }
        
        .articulo-dropdown-toggle svg {
            width: 20px !important;
            height: 20px !important;
        }
        
        .articulo-dropdown-menu {
            font-size: 14px !important;
        }
        
        .articulo-dropdown-item {
            padding: 8px 10px !important;
        }
    }

    /* Para pantallas muy pequeñas */
    @media (max-width: 480px) {
        .article__separator-icons {
            padding: 0px;
        }

        .separator-icon {
            gap: 8px !important;
        }

        .article__separator-icons .social-icons {
            gap: 8px !important;
        }

        /* Reducir ligeramente el tamaño de los iconos en pantallas muy pequeñas */
        .article__separator-icons svg {
            width: 20px !important;
            height: 20px !important;
        }

        /* Ajustar tamaño de texto para mantener proporción */
        .footer-text,
        .likes-text,
        #palabra-min {
            font-size: 12px !important;
        }
        
        .articulo-report-modal {
            padding: 20px !important;
            margin: 10px !important;
            border-radius: 12px !important;
            width: 95vw !important;
            max-width: none !important;
            max-height: 90vh !important;
            overflow-y: auto !important;
        }
        
        .articulo-report-modal h3 {
            font-size: 18px !important;
            margin: 0 0 8px 0 !important;
        }
        
        .articulo-report-modal p {
            font-size: 14px !important;
            margin: 0 0 12px 0 !important;
        }
        
        .articulo-report-option {
            padding: 10px !important;
            font-size: 14px !important;
        }
        
        .articulo-report-close {
            width: 32px !important;
            height: 32px !important;
            font-size: 20px !important;
        }
        
        .articulo-report-textarea {
            min-height: 80px !important;
            font-size: 14px !important;
        }
        
        .articulo-report-buttons {
            gap: 6px !important;
        }
        
        .articulo-report-buttons button {
            padding: 10px 12px !important;
            font-size: 14px !important;
        }
    }

    .articulo-dropdown-container {
        position: relative;
        display: inline-block;
    }

    .swal2-icon.swal2-error {
        color: #F1928D!important;
        border-color: #F1928D!important;
    }

    .swal2-icon.swal2-error .swal2-x-mark-line-left, .swal2-icon.swal2-error .swal2-x-mark-line-right {
        background-color: #F1928D !important;
    }

    .articulo-dropdown-item {
        display: flex !important;
        align-items: center !important;
        padding: 8px 12px;
        text-decoration: none;
        border-radius: 10px !important;
        border-bottom: 1px solid #f0f0f0;
        transition: background-color 0.2s;
        font-size: 14px;
        cursor: pointer;
        color: #363636!important;
        background: white;
        font-weight: 650;
        gap: 8px !important;
        position: relative;
        z-index: 1;
    }

    .articulo-dropdown-item:hover {
        background-color:rgb(235, 235, 235) !important;
    }

    .dark .articulo-dropdown-item {
        color: #ffffff !important;
        background: transparent !important;
        border-bottom: none !important;
    }

    .dark .articulo-dropdown-item:last-child {
        border-bottom: none !important;
    }

    .dark .articulo-dropdown-item:hover,
    .dark .articulo-dropdown-item:focus-visible {
        background: rgba(245, 125, 118, 0.18) !important;
        color: #ffffff !important;
        outline: none !important;
    }

    .dark .articulo-dropdown-item svg,
    .dark .articulo-dropdown-item .lucide-flag {
        stroke: #ffffff !important;
        fill: none !important;
        color: #ffffff !important;
    }

    .pink-article .articulo-dropdown-item,
    .dark .pink-article .articulo-dropdown-item {
        color: #363636 !important;
        background: white !important;
        border-bottom: 1px solid #f0f0f0 !important;
    }

    .pink-article .articulo-dropdown-item:last-child,
    .dark .pink-article .articulo-dropdown-item:last-child {
        border-bottom: 1px solid #f0f0f0 !important;
    }

    .pink-article .articulo-dropdown-item:hover,
    .pink-article .articulo-dropdown-item:focus-visible,
    .dark .pink-article .articulo-dropdown-item:hover,
    .dark .pink-article .articulo-dropdown-item:focus-visible {
        background-color: rgb(235, 235, 235) !important;
        color: #363636 !important;
        outline: none !important;
    }

    .pink-article .articulo-dropdown-item svg,
    .pink-article .articulo-dropdown-item .lucide-flag,
    .dark .pink-article .articulo-dropdown-item svg,
    .dark .pink-article .articulo-dropdown-item .lucide-flag {
        stroke: #000000 !important;
        fill: none !important;
        color: #000000 !important;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(8px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .pink-article .bookmark-icon svg path{
        fill: #ffffff !important;
    }

    .pink-article .texto-menuL{
        color: #000000 !important;
    }

    .pink-article .highlighted{
        background: #dbb3b1a8 !important;
    }

    .pink-article .highlighted:hover {
        background: #E9EAE4 !important;
    }

    /* Estilos en comentarios en tarjetas rosadas */

    .pink-article .com-nombre {
        color: #000000 !important;
    }

    .pink-article .com-user {
        color: #505050 !important;
    }

    .pink-article .cont-com {
        background-color: #ffffff !important;
    }

    .pink-article .cont-com p {
        color: #000000 !important;
    }

    .pink-article .fa-share:before {
        color: #000000 !important;
    }

    .pink-article .content__comentario p{
        color: #000000 !important;
    }

    .pink-article .content__comentario a.icon {
        color: #000000 !important;
    }

    .pink-article .blogui-comentario .content__comentario .body__comentario a{
        color: #ffffff !important;
    }

    .pink-article .blogui-comentario .content__comentario .body__comentario a strong{
        color: #ffffff !important;
    }

    /* Mejorar iconos en comentarios solo en artículos rosados */
    .pink-article .blogui-comentario svg {
        overflow: visible !important;
    }
    
    .pink-article .like-button svg {
        overflow: visible !important;
    }

    .pink-article .blogui-mention {
        color: #ffffff !important;
    }

    .pink-article .like-button,
    .pink-article .like-button span {
        color: #000000 !important;
    }

    .pink-article .like-button svg path {
        fill: none !important;
        stroke: #333333 !important;
    }

    .pink-article .blogui-comentario svg path {
        vector-effect: non-scaling-stroke;
    }

    .pink-article .liked svg path {
        fill: #ffffff !important;
        stroke: none !important;
    }

    .pink-article .like-button:hover svg path {
        fill: #ffffff !important;
        stroke: none !important;
    }

    .pink-article .articulo-dropdown-toggle svg {
        fill: currentColor !important;
        stroke: none !important;
    }

    .pink-article .articulo-dropdown-toggle svg path,
    .pink-article .articulo-dropdown-toggle svg circle {
        fill: currentColor !important;
        stroke: none !important;
    }

    .pink-article .articulo-dropdown-container .articulo-dropdown-toggle svg,
    .pink-article .articulo-dropdown-container .articulo-dropdown-toggle svg path,
    .pink-article .articulo-dropdown-container .articulo-dropdown-toggle svg circle {
        fill: currentColor !important;
        stroke: none !important;
    }

    .dark .pink-article .articulo-dropdown-toggle svg,
    .dark .pink-article .articulo-dropdown-toggle svg path,
    .dark .pink-article .articulo-dropdown-toggle svg circle {
        fill: currentColor !important;
        stroke: none !important;
    }

    .dark .pink-article .articulo-dropdown-container .articulo-dropdown-toggle svg,
    .dark .pink-article .articulo-dropdown-container .articulo-dropdown-toggle svg path,
    .dark .pink-article .articulo-dropdown-container .articulo-dropdown-toggle svg circle {
        fill: currentColor !important;
        stroke: none !important;
    }

    .pink-article .blogui-comentario .content__comentario .etiqueta-no-verificado {
        background-color: #ffffff !important;
        color: #000000 !important;
    }

    .pink-article li {
        color: #333333 !important;
    }

    .pink-article .contenido strong{
        color: #000000 !important;
    }

    .pink-article #palabra-min{
        color: #000000 !important;
    }

    .pink-article .btn-ocultar {
        color: #ffffff !important;
    }

    .pink-article .menu-lateral::after {
        background-color: #ffffff !important;
    }

    .dark .pink-article {
        background-color: #E2988F !important;
        color: #000000 !important;
    }

    .dark .pink-article .article_color {
        background-color: #ffffff !important;
    }

    .dark .pink-article .article h1,
    .dark .pink-article .article h2,
    .dark .pink-article .article h3,
    .dark .pink-article .article h4,
    .dark .pink-article .article h5,
    .dark .pink-article .article h6 {
        color: #000000 !important;
    }

    .dark .pink-article .article p, .dark .pink-article .article li, .dark .pink-article .article span {
        color: #000000 !important;
    }

    .dark .pink-article .article a {
        color: #000000 !important;
    }

    .dark .pink-article .contenido a strong {
        color: #ffffff !important;
    }

    .dark .pink-article .comentario-objetivo-resaltado::before {
        background: #ffffff !important;
    }

    .dark .pink-article .comentario-objetivo-resaltado {
        border-color: #ffffff !important;
    }

    .dark .pink-article .author-article {
        color: #000000 !important;
    }

    .dark .pink-article .tags a {
        color: #000000 !important;
    }

    .dark .pink-article .card-button-pop {
        color: #000000 !important;
    }

    .dark .pink-article .menu-lateral ul li .option-icon svg * {
        fill: #000000 !important;
        stroke: #000000 !important;
    }

    .dark .pink-article .menu-lateral ul li a:hover .menu-icon * {
        fill: #ffffff !important;
        stroke: #ffffff !important;
    }

    .dark .pink-article .info-item {
        border: 2px solid #ffffff !important;
        color: #ffffff !important;
        background-color: #e6787a !important;
    }

    .dark .pink-article .info-item:hover {
        background-color: #ffffff !important;
        color: #e6787a !important;
        border: 2px solid #e6787a !important;
    }

    .dark .pink-article .btn-siguiente-blogui {
        border: 2px solid #ffffff !important;
    }

    .dark .pink-article .menu-lateral ul li a:hover::after {
        background-color: #ffffff !important;
    }

    .dark .pink-article .article__separator-icons .modal-content svg * {
        fill: #f1928d !important;
        stroke: #f1928d !important;
    }

    .dark .pink-article .categoria-badge {
        background-color: #ffffff !important;
        border: 1px solid #ffffff !important;
    }

    .dark .pink-article .categoria-badge:hover {
        color: #000000 !important;
    }

    .dark .pink-article .categoria-badge:hover span {
        color: #000000 !important;
    }

    .dark .pink-article .tag {
        background-color: #ffffff !important;
        color: #e6787a !important;
    }

    .dark .pink-article .tag:hover {
        background-color: #e6787a !important;
        color: #ffffff !important;
    }

    .dark .pink-article .categoria-badge span {
        color: #F1928D !important;
    }

    .dark .pink-article #contenidoArticulo a {
        color: #ffffff !important;
    }

    .dark .pink-article .menores-badge{
        background-color: #DC2626 !important;
    }

    .dark .pink-article .menores-badge span{
        color: #ffffff !important;
    }

    .dark .pink-article .insignia-verificado circle {
        fill: #ffffff !important;
    }

    .dark .pink-article .insignia-verificado text {
        fill: #F2928E !important;
    }

    .dark .pink-article .article__separator-icons svg {
        overflow: visible !important;
    }
    
    .dark .pink-article .iconos-responsive svg {
        overflow: visible !important;
    }
    
    .dark .pink-article a.like-icon svg {
        overflow: visible !important;
    }

    .dark .pink-article .article__separator-icons svg path,
    .dark .pink-article .article__separator-icons svg{
        fill: none !important;
        stroke: #333333 !important;
    }

    .dark .pink-article .article__separator-icons svg use{
        fill: none !important;
        stroke: #333333 !important;
    }

    .dark .pink-article .article__separator-icons .share-icon *{
        fill: none !important;
        stroke: #333333 !important;
    }

    .dark .pink-article .article__separator-icons svg .pencil-icon{
        fill: #333333 !important;
        stroke: #333333 !important;
    }

    .dark .pink-article .article__separator-icons .iconos-responsive:hover,
    .dark .pink-article .article__separator-icons .iconos-responsive:hover svg,
    .dark .pink-article .article__separator-icons .iconos-responsive:hover path,
    .dark .pink-article .article__separator-icons .iconos-responsive:hover svg * {
        color: #F1928D !important;
        fill: #F1928D !important;
        stroke: #333333 !important;
    }

    .dark .pink-article .article__separator-icons .liked svg path,
    .dark .pink-article .article__separator-icons .saved svg path{
        fill: #F1928D !important;
        stroke: #F1928D !important;
    }

    .dark .pink-article .bookmark-icon svg path{
        fill: #ffffff !important;
    }

    .dark .pink-article .texto-menuL{
        color: #000000 !important;
    }

    .dark .pink-article .highlighted{
        background: #dbb3b1a8 !important;
    }

    .dark .pink-article .highlighted:hover {
        background: #E9EAE4 !important;
    }

        /* Estilos en comentarios en tarjetas rosadas */

    .dark .pink-article .com-nombre {
        color: #000000 !important;
    }

    .dark .pink-article .com-user {
        color: #505050 !important;
    }

    .dark .pink-article .cont-com {
        background-color: #ffffff !important;
    }

    .dark .pink-article .cont-com p {
        color: #000000 !important;
    }

    .dark .pink-article .fa-share:before {
        color: #000000 !important;
    }

    .dark .pink-article .content__comentario p{
        color: #000000 !important;
    }

    .dark .pink-article .content__comentario a.icon {
        color: #000000 !important;
    }

    .dark .pink-article .blogui-comentario .content__comentario .body__comentario a{
        color: #ffffff !important;
    }

    .dark .pink-article .blogui-comentario .content__comentario .body__comentario a strong{
        color: #ffffff !important;
    }

    .dark .pink-article .blogui-comentario svg {
        overflow: visible !important;
    }
    
    .dark .pink-article .like-button svg {
        overflow: visible !important;
    }

    .dark .pink-article .blogui-mention {
        color: #ffffff !important;
    }

    .dark .pink-article .like-button,
    .dark .pink-article .like-button span {
        color: #000000 !important;
    }

    .dark .pink-article .like-button svg path {
        fill: none !important;
        stroke: #333333 !important;
    }

    .dark .pink-article .liked svg path {
        fill: #ffffff !important;
        stroke: none !important;
    }

    .dark .pink-article .like-button:hover svg path {
        fill: #ffffff !important;
        stroke: none !important;
    }

    .dark .pink-article .dropdown-toggle__tres_puntos{
        color: #000000 !important;
    }

    .dark .pink-article .fa-ellipsis-h:before {
        color: #000000 !important;
    }

    .dark .pink-article li {
        color: #333333 !important;
    }

    .dark .pink-article .contenido strong{
        color: #000000 !important;
    }

    .dark .pink-article #palabra-min{
        color: #000000 !important;
    }

    .dark .pink-article .btn-ocultar {
        color: #ffffff !important;
    }

    .dark .pink-article .menu-lateral::after {
        background-color: #ffffff !important;
    }

    /* Mejorar iconos en comentarios en modo oscuro solo en artículos rosados */
    .dark .pink-article .blogui-comentario svg {
        overflow: visible !important;
    }
    
    .dark .pink-article .blogui-comentario svg path {
        vector-effect: non-scaling-stroke;
    }
    
    .dark .pink-article .like-button svg {
        overflow: visible !important;
    }

    .dark .pink-article .blogui-mention {
        color: #ffffff !important;
    }

    .dark .pink-article .like-button,
    .dark .pink-article .like-button span {
        color: #000000 !important;
    }

    .dark .pink-article .like-button svg path {
        fill: none !important;
        stroke: #333333 !important;
    }

    .dark .pink-article .liked svg path {
        fill: #ffffff !important;
        stroke: none !important;
    }

    .dark .pink-article .like-button:hover svg path {
        fill: #ffffff !important;
        stroke: none !important;
    }

    .dark .pink-article .dropdown-toggle__tres_puntos{
        color: #000000 !important;
    }

    .dark .pink-article .fa-ellipsis-h:before {
        color: #000000 !important;
    }

    .dark .pink-article .blogui-comentario .content__comentario span {
        color: #000000 !important;
    }

    .dark .pink-article .blogui-comentario .content__comentario .etiqueta-no-verificado {
        background-color: #ffffff !important;
        color: #000000 !important;
    }

    .dark .pink-article .blogui-comentario .content__comentario .blogui-mention {
        color: #ffffff !important;
    }

    @media screen and (max-width: 1023px) {
        .pink-article .menu-lateral ul li .option-icon svg * {
            fill: #ffffff !important;
            stroke: #ffffff !important;
        }

        .dark .pink-article .menu-lateral ul li .option-icon svg * {
            fill: #ffffff !important;
            stroke: #ffffff !important;
        }
        .pink-article .menu-lateral ul li .option-icon svg.menu-icon.blogui-challenge * {
            fill: #f1887e !important;
            stroke: #f1887e !important;
        }

        .pink-article .menu-lateral ul li #homeMenu .menu-icon path {
            fill: #ffffff !important;
            stroke: #ffffff !important;
        }

        .pink-article .menu-lateral ul li #homeMenu .menu-icon polyline {
            fill: #ffffff !important;
            stroke: #000000 !important;
        }

        .pink-article .menu-lateral ul li #homeMenu:hover .menu-icon path {
            fill: #ffffff !important;
            stroke: #ffffff !important;
        }

        .pink-article .menu-lateral ul li #homeMenu:hover .menu-icon polyline {
            fill: #ffffff !important;
            stroke: #E2988F !important;
        }
        .pink-article .texto-menuL{
            color: #ffffff !important;
        }
        .dark .pink-article .texto-menuL {
            color: #ffffff !important;
        }

        .pink-article .menu-lateral ul li #guardadosMenu .menu-icon path{
            fill: #ffffff !important;
            stroke: #000000 !important;
        }

        .pink-article .menu-lateral ul li #guardadosMenu .menu-icon polyline{
            fill: #ffffff !important;
            stroke: #000000 !important;
        }

        .dark .pink-article .menu-lateral ul li #guardadosMenu .menu-icon path{
            fill: #ffffff !important;
            stroke: #000000 !important;
        }

        .dark .pink-article .menu-lateral ul li #guardadosMenu .menu-icon polyline{
            fill: #ffffff !important;
            stroke: #000000 !important;
        }

        .pink-article .menu-lateral ul li #guardadosMenu:hover .menu-icon path{
            fill: #f57d76 !important;
            stroke: #ffffff !important;
        }

        .dark .pink-article .menu-lateral ul li #guardadosMenu:hover .menu-icon path{
            fill: #f57d76 !important;
            stroke: #ffffff !important;
        }

        .pink-article .menu-lateral ul li #guardadosMenu:hover .menu-icon polyline{
            fill: #f57d76 !important;
            stroke: #ffffff !important;
        }

        .dark .pink-article .menu-lateral ul li #guardadosMenu:hover .menu-icon polyline{
            fill: #f57d76 !important;
            stroke: #ffffff !important;
        }
    }

    .estilo-data-articulo {
        background: #FFAFA4;
        color: black;
        padding: 10px;
        text-align: left;
        width: 100%;
        position: fixed;
        top: 0;
        left: 0;
        margin-top: 100px;
        font-size: .7em;
        z-index: 10;
    }

    .articles.horizontal .resume-article .footer-article {
        justify-content: flex-start;

    }

    .articles.horizontal .resume-article .content-article {
        justify-content: flex-start;
        margin: 0 20px;
        width: -webkit-fill-available !important;
        height: max-content !important;
    }

    .liked svg, .liked path, .active svg, .active path, .saved svg, .saved path{
        fill: #f1928d !important;
        stroke: #f1928d !important;
    }

    .active:hover svg, .active:hover path, .saved:hover svg, .saved:hover path, .liked:hover svg, .liked:hover path{
        fill: #f1928d !important;
        stroke: #333333 !important;
    }

    .articles.horizontal {
       flex-direction: row;
       width: auto;
       max-width: 840px;
       padding: 0px 10px;
       margin-left: 20px;
       margin-right: 20px;
       height: 390px !important;
       overflow: hidden;
       overflow-x: auto;
       align-items: center;
       justify-content: flex-start;
       display: flex;
       gap: 20px;
    }

    #reading-progress {
        position: fixed !important;
        top: 120px !important;
        right: 20px !important;
        background: rgba(241, 146, 141, 0.9) !important;
        color: white !important;
        padding: 8px 12px !important;
        border-radius: 20px !important;
        font-size: 14px !important;
        font-weight: 600 !important;
        z-index: 1000 !important;
        opacity: 0;
        transition: opacity 0.3s ease-in-out !important;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15) !important;
        backdrop-filter: blur(10px) !important;
    }

    .fade-in-progreso {
        opacity: 1 !important;
    }

    .fade-out-progreso {
        opacity: 0 !important;
    }

    /* Estilos para el botón de siguiente blogui */
    .btn-siguiente-blogui:hover {
        transform: translateY(-2px) !important;
        box-shadow: 0 6px 20px rgba(241, 146, 141, 0.4) !important;
    }

    .btn-siguiente-blogui:active {
        transform: translateY(0) !important;
    }

    /* Estilos para el badge "Ya estás al día" */
    .badge-ya-estas-al-dia {
        background: rgba(26, 20, 18, 0.8) !important;
        border: 1px solid rgba(241, 146, 141, 0.5) !important;
        color: white !important;
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        transition: all 0.3s ease;
    }

    .badge-ya-estas-al-dia:hover {
        border-color: rgba(241, 146, 141, 0.7) !important;
        background: rgba(26, 20, 18, 0.9) !important;
    }

    .highlighted {
        background: #dbb3b1a8;
        font-size: inherit;
        cursor: pointer;
        position: relative !important;
    }

    .dark .highlighted {
        background: #82605ea8;
    }

    .highlighted:hover {
        background: #f1928dCF;
    }

    .highlighted .toolbar__content {
        display: none;
        user-select: none;
    }

    .saved {
        font-size: inherit;
        cursor: pointer;
        position: relative !important;
        display: inline-flex;
        align-items: center;
    }

    .saved svg {
        fill: #f1928dCF;
    }

    .saved .toolbar__content {
        display: none;
        user-select: none;
    }

    .toolbar__menu {
        display: flex;
        align-items: center;
        background-color: #303030;
        fill: #FEFAFA;
        border-radius: 3px;
        list-style: none;
        position: relative;
    }

    .toolbar__menu::before {
        position: absolute;
        content: '';
        top: -7px;
        left: 30%;
        width: 10px;
        height: 10px;
        transform: rotate(45deg);
        background-color: #303030;
        z-index: -1;
    }

    .toolbar__menu .toolbar__menu-item {
        padding: 3px;
    }

    .toolbar__menu .toolbar__menu-item:hover {
        background-color: #202020;
    }

    /* Estilos para botones deshabilitados */
    .semi-round.disabled {
        background-color: #666666 !important;
        color: #333333 !important;
        cursor: not-allowed !important;
        pointer-events: none;
        opacity: 1;
    }

    .semi-round.disabled:hover {
        background-color: #666666 !important;
        color: #333333 !important;
        opacity: 1;
    }

    .semi-round.disabled .icon-button {
        color: #333333 !important;
    }

    /* Estilos para el editor en modo edición */
    #editor {
        min-height: 100px;
        overflow-y: hidden;
        padding: 10px;
        box-sizing: border-box;
        font-family: "Roboto Serif", serif;
        font-size: 20px !important;
        line-height: 1.5;
        border: 1px solid transparent;
        border-radius: 8px;
        outline: none;
        white-space: pre-wrap;
        word-wrap: break-word;
        transition: border-color 0.3s ease;
        position: relative;
        z-index: 1;
    }

    /* Mostrar el borde cuando el editor esté listo */
    #editor.editor-ready {
        border: 1px solid #ccc;
    }

    /* Mostrar el toolbar del CKEditor siempre */
    .ck-balloon-panel {
        opacity: 1 !important;
        visibility: visible !important;
        transition: opacity 0.3s ease, visibility 0.3s ease !important;
    }

    /* Asegurar que el toolbar sea visible */
    .ck-editor__editable:focus ~ .ck-balloon-panel,
    .ck-editor__editable:focus + .ck-balloon-panel,
    .ck-balloon-panel {
        opacity: 1 !important;
        visibility: visible !important;
    }

    /* Mostrar el botón de "Click to edit block" siempre */
    .ck-block-toolbar-button {
        opacity: 1 !important;
        visibility: visible !important;
        transition: opacity 0.3s ease, visibility 0.3s ease !important;
    }

    /* Asegurar que el botón sea visible */
    .ck-editor__editable:focus ~ .ck-block-toolbar-button,
    .ck-editor__editable:focus + .ck-block-toolbar-button,
    .ck-block-toolbar-button {
        opacity: 1 !important;
        visibility: visible !important;
    }

    /* Ocultar el "Powered by CKEditor" */
    .ck-powered-by-balloon {
        display: none !important;
    }

    /* Eliminar scroll interno del CKEditor */
    .ck-editor__editable {
        overflow: hidden !important;
        max-height: none !important;
        height: auto !important;
    }

    /* Eliminar scroll de contenedores del CKEditor */
    .ck-editor__main {
        overflow: hidden !important;
    }

    .ck.ck-editor__main > .ck-editor__editable {
        overflow: hidden !important;
        max-height: none !important;
        height: auto !important;
    }

    /* Estilos para el modal de programar en modo edición */
    .view-programar {
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.3s ease;
    }

    /* Mostrar el modal cuando esté listo */
    .view-programar.modal-ready {
        opacity: 1;
        pointer-events: auto;
    }

    /* Borde superior arriba de los botones finales en modo edición */
    .editor-buttons {
        border-top: 1px solid #e0e0e0;
        margin-top: 20px;
    }

    .flash-highlight {
        animation: highlightFlash 1.2s ease-out;
    }

    @keyframes highlightFlash {
        0% { background-color: yellow; }
        100% { background-color: transparent; }
    }


    @media screen and (max-width: 800px) {
        .articles.horizontal {
            width: 90%;
        }

        .articles.horizontal .resume-article .content-article {
            width: 100vw;
        }
    }

    /* Media queries para reducir line-height y margin en pantallas pequeñas */
    @media (max-width: 768px) {
        .article__header .categoria-badge span {
            line-height: 14px !important;
        }

        .categoria-badge-container {
            margin-bottom: 0.8rem !important;
        }
        
        .categoria-badge {
            text-align: center !important;
            justify-content: center !important;
            align-items: center !important;
            display: inline-flex !important;
            padding: 6px 6px !important;
        }
        
        .categoria-badge span {
            text-align: center !important;
        }

        .article__header h5 {
            line-height: 45px !important;
            margin-bottom: 0.8rem !important;
        }

        .article__header p {
            line-height: 22px !important;
        }

        .article__header span {
            line-height: 18px !important;
        }

        .user-info__right p, .user-info__right span {
            line-height: 20px !important;
        }

        .user_name {
            line-height: 20px !important;
        }

        .user-info {
            margin-bottom: 12px !important;
            padding-bottom: 1.5rem !important;
        }

        .user-info__right2 {
            margin-left: 3px;
        }

        .user_biografia {
            margin: 0px !important;
        }

        #descripcionArticulo {
            margin-bottom: 1.5rem !important;
        }
    }

    @media (max-width: 480px) {
        .article__header .categoria-badge span {
            line-height: 12px !important;
        }
        
        .categoria-badge {
            text-align: center !important;
            justify-content: center !important;
            align-items: center !important;
            display: inline-flex !important;
            padding: 6px 6px !important;
        }
        
        .categoria-badge span {
            text-align: center !important;
        }

        .article__header h5 {
            line-height: 35px !important;
            margin-bottom: 0.6rem !important;
        }

        .article__header p {
            line-height: 18px !important;
        }

        .article__header span {
            line-height: 16px !important;
        }

        .user-info__right p, .user-info__right span {
            line-height: 18px !important;
        }

        .user_name {
            line-height: 18px !important;
        }

        .user-info {
            margin-bottom: 10px !important;
            padding-bottom: 1.2rem !important;
        }

        .user-info__right2 {
            margin-left: 2px;
        }

        #descripcionArticulo {
            margin-bottom: 1.2rem !important;
        }
    }

    @media screen and (max-width: 500px) {
        .articles.horizontal {
            width: 90%;
        }

        .separator-icon {
            gap: 8px;
        }

        .articles.horizontal .resume-article .content-article {
            width: 100vw;
        }

        #scrollDer {
            height: 15px;
            display: none;
        }

        #scrollIzq {
            height: 15px;
            display: none;
        }
    }

    .contenido ul {
        padding-left: 40px;
    }

    .contenido ol {
        padding-left: 40px;
    }

    .contenido li {
        font-size: 16px;
    }

    .contenido strong {
        font-size: 20px;
    }

    .container__crear__articulo ul {
        padding-left: 20px;
    }

    .container__crear__articulo ol {
        padding-left: 20px;
    }

    .container__crear__articulo p {
        font-size: 20px;
        margin-top: 10px;
        margin-bottom: 10px;
    }

    .container__crear__articulo strong {
        font-size: 20px;
    }

    .container__crear__articulo h3 {
        font-size: 30px;
    }

    .container__crear__articulo h5 {
        margin-top: 20px;
        margin-bottom: 20px;
        font-size: 30px;
    }

    .articulo__input {
        padding-left: 0px;
        padding-right: 0px;
        height: 65px;
    }

    .contText {
        position: relative;
        height: auto;
    }

    #highlightedText {
        position: absolute;
        top: 0;
        left: 0;
        width: 99%;
        height: 100%;
        pointer-events: none;
        padding: 8px;
        margin-left: 3px;
        border: 1px solid transparent;
        color: transparent;
        z-index: 1;
        overflow: hidden;
        white-space: pre-wrap;
    }

    /* #editor {
        position: relative;
        z-index: 2;
        height: 400px; 
        /* font-family: "Roboto", sans-serif !important; 
        font-size: 20px !important;
    }*/
    #editor {
        position: relative;
        z-index: 1;
        margin-bottom: 0px;
        padding-bottom: 10px;
        overflow: hidden;
        font-family: "Roboto Serif", serif !important;
        font-size: 20px !important;
        line-height: 1.5;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 4px;
        min-height: 150px;
        outline: none;
        /* Para correguir el scroll*/
        overflow-y: hidden;
        /* Ocultar desplazamiento vertical */
        min-height: 100px;
        /* Altura mínima */
        padding: 10px;
        box-sizing: border-box;
        /* Incluye padding y border en el tamaño total */
        white-space: pre-wrap;
        /* Mantiene los saltos de línea */
        word-wrap: break-word;
        /* Ajusta palabras largas */
        border: 1px solid #ccc;
        border-radius: 8px;
    }

    .ck .ck-placeholder:before,
    .ck.ck-placeholder:before,
    .ck-editor__editable.ck-placeholder:before {
        font-size: 16px !important;
        font-family: "Roboto Serif", serif !important;
    }

    @media (max-width: 768px) {
        .ck .ck-placeholder:before,
        .ck.ck-placeholder:before,
        .ck-editor__editable.ck-placeholder:before {
            font-size: 14px !important;
            font-family: "Roboto Serif", serif !important;
        }
    }

    .modal-content{
        flex: none;
    }

    #editor p {
        margin: 10px 0;
        font-family: inherit;
        font-size: inherit;
    }

    #editor::-webkit-scrollbar {
        display: none;
    }

    .highlight-error {
        text-decoration: none;
        border-bottom: 1px solid rgba(255, 0, 0, 0.3);
        color: inherit;
        display: inline;
        cursor: pointer;
        white-space: nowrap;
        word-wrap: normal;
        font-size: inherit;
        font-weight: inherit;
        cursor: pointer;
    }

    #highlightedText figure {
        opacity: 0;
    }

    #highlightedText a {
        color: transparent;
    }

    .image-input {
        object-fit: cover;
    }

    .image figcaption {
        font-size: 20px;
    }

    .anclado {
        display: none;
    }

    /* Estilos de menu lateral */
    .perfil-titulo {
        z-index: 3 !important;
        margin-top: auto !important;
    }

    .menu-lateral {
        top: 175px;
    }

    .menu-lateral ul li a {
        position: relative;
    }

    .menu-lateral ul li #homeMenu .option-icon {
        margin-left: -5px;
    }

    .menu-lateral ul li #homeMenu .menu-icon use {
        fill: #f57d76;
    }

    .menu-lateral ul li #homeMenu .menu-icon path {
        fill: #f57d76;
    }

    .menu-lateral ul li #homeMenu .menu-icon svg {
        fill: #f1928d;
        transform: scale(1.2);
    }

    @keyframes expandAfter {
        from {
            width: 0;
        }

        to {
            width: 55px;
        }
    }


    @media only screen and (min-width:885px) and (max-width: 1900px) {
        /* .textarea-custom-height {
            min-height: 50px !important;
        } */
    }

    @media only screen and (min-width:300px) and (max-width: 770px) {
        .containerScroll {
            display: flex;
            align-items: center;
            overflow: visible;
            position: relative;
            height: 350px;
        }
    }

    @media only screen and (min-width:300px) and (max-width: 884px) {
        .menu-lateral ul p,
        .menu-lateral ul svg {
            color: rgb(255, 255, 255) !important;
        }
        .fondo-blanco .menu-lateral ul li .option-icon svg {
            fill:rgb(255, 255, 255) !important;
        }
        .menu-lateral {
            top: auto !important;
        }

        .content-footer {
            margin-bottom: 70px;
        }

        .dark nav svg {
            fill: #FEFFFA !important;
        }

        .article {
            width: 85% !important;
        }

        .articles.horizontal {
            margin-right: 0px !important;
            margin-top: 0px;
        }

        .containerScroll {
            display: flex;
            align-items: center;
            overflow: visible;
            position: relative;
        }

        .perfil-titulo {
            width: 100%;
            top: 70px !important;
            margin-left: 0px;
        }

        .article__header>h5 {
            font-size: 35px !important;
        }

        .article__header>p {
            font-size: 14px !important;
        }

        .user_biografia {
            font-size: 11px;
        }

        .user_name span {
            font-size: 13px !important;
        }

        .article p {
            font-size: 14.5px !important;
        }

        .article__header #descripcionArticulo {
            font-size: 16px !important;
        }

        .user-info__right>p {
            font-size: 14px !important;
        }

        .user-info__right2 {
            display: none !important;
        }

        
        .separator-icon .icon a[title="Reportar artículo"] {
            width: 18px !important;
            height: 18px !important;
        }
        
        .separator-icon .icon a[title="Reportar artículo"] svg {
            width: 18px !important;
            height: 18px !important;
        }

        .contenido h5 {
            font-size: 16.62px !important;
        }

        .contenido strong {
            font-size: inherit !important;
        }

        #app-articulo {
            margin-top: 155px !important;
            bottom: 100px !important;
        }

        .article {
            margin-bottom: 30px;
        }

        .contenido i {
            font-size: 14.5px !important;
        }

        .contenido ul li {
            font-size: 14.5px !important;
        }

        .container__crear__articulo {
            margin-top: 110px !important;
            /*padding: 10px 40px 40px 40px !important;*/
        }

        .editor-buttons {
            bottom: 70px !important;
        }

        .editor-buttons button {
            margin: 0px 13px !important;
        }

        #editor {
            margin-bottom: 0px !important;
        }

        .editor-buttons button span {
            /*color: #CCCCCC;*/
        }

        .card-programar p.descripcion {
            font-size: 13px;
        }

        .card-programar p.title {
            font-size: 13px;
        }

        .inputs-programar input {
            font-size: 11px;
        }

        .inputs-programar select {
            font-size: 11px;
        }

        .card-programar .buttons-programar input[type="button"] {
            width: 65px;
            height: 25px;
            font-size: 11px;
        }

        .container__crear__articulo p {
            font-size: 14.62px;
        }

        #editor ol {
            font-size: inherit;
        }

        .container__crear__articulo I {
            font-size: inherit;
        }

        .container__crear__articulo strong {
            font-size: inherit;
        }

        .articulo__input {
            font-size: 18.48px;
            padding: 5px 25px !important;
        }

        /* .textarea-custom-height {
            height: 45px !important;
        } */

        * {
            font-size: inherit;
        }

        .articulo__input.articulo__descripcion {
            font-weight: 400;
            font-size: 14.62px;
            resize: none;
        }

        .tagify__input {
            font-size: 14.32px;
        }

        .tagify__input {
            padding: 5px 25px !important;
        }

        .tagify__tag>div>:only-child {
            width: 100%;
            font-size: 14px;
        }

        .contText {
            position: relative;
            height: auto;
        }

        .todo {
            gap: 10px;
        }
    }

    @media only screen and (min-width: 1024px) and (max-width:1036px) {
        .container__crear__articulo {
            margin-left: 100px !important;
        }
    }

    @media only screen and (min-width: 360px) and (max-width: 1023px) {
        .container__crear__articulo {
            margin-bottom: 130px !important;
        }
    }

    @media only screen and (min-width: 885px) and (max-width:1023px) {
        .perfil-titulo {
            top: 90px;
        }
    }

    .editor-buttons {
        /*bottom: 0 !important;*/
        background-color: var(--bg-primary);
    }

    body.dark .editor-buttons {
        background-color: #363636;
    }

    main.modal-open .editor-buttons {
        background-color: #727272e6;
        opacity: 0.1;
    }

    .archivar-link {
        display: none;
    }

    .dropMenu {
        display: flex;
    }

    p .btn-ocultar,
    figure .btn-ocultar {
        background: none;
        border: none;
        color: #ea806e;
        color: #fdbbb0;
        font-size: 10px;
        text-decoration: underline;
        display: block;
        margin: 5px auto 0 auto;
        text-align: center;
        width: fit-content;
    }

    /* Guiones*/
    #contenidoArticulo {
        text-align: justify;
        word-wrap: break-word;
    }

    .contenido {
        text-align: justify;
        hyphens: auto;
        word-break: break-word;
        line-height: 1.6;
        /* font-family: Arial, sans-serif;*/
    }

    #contenidoArticulo figure,
    .contenido figure {
        position: relative !important;
    }

    #contenidoArticulo figure img,
    .contenido figure img {
        max-width: 100% !important;
        height: auto !important;
        object-fit: contain !important;
    }

    #contenidoArticulo figure img.none,
    .contenido figure img.none {
        display: none !important;
    }

    #contenidoArticulo img:not(figure img),
    .contenido img:not(figure img) {
        max-width: 100% !important;
        height: auto !important;
        display: block !important;
        margin: 20px auto !important;
    }

    #contenidoArticulo p.has-image,
    .contenido p.has-image {
        display: inline-block !important;
        width: fit-content !important;
        max-width: 100% !important;
        margin: 10px 10px 10px 0 !important;
        vertical-align: top !important;
        text-align: center !important;
    }

    #contenidoArticulo p.has-image img,
    .contenido p.has-image img {
        max-width: 100% !important;
        width: auto !important;
        height: auto !important;
        display: block !important;
        margin: 0 !important;
        vertical-align: top !important;
        float: none !important;
    }

    #contenidoArticulo p.has-image img.none,
    .contenido p.has-image img.none {
        display: none !important;
    }

    #contenidoArticulo p img.none,
    .contenido p img.none {
        display: none !important;
    }

    #contenidoArticulo figure.image-style-inline,
    .contenido figure.image-style-inline {
        display: inline-block !important;
        width: auto !important;
        max-width: 100% !important;
        margin: 10px 10px 10px 0 !important;
        vertical-align: top !important;
        text-align: center !important;
        float: none !important;
        align-items: flex-start !important;
        justify-content: flex-start !important;
        flex-direction: column !important;
        padding: 3px !important;
    }

    #contenidoArticulo figure.image-style-inline img,
    .contenido figure.image-style-inline img {
        max-width: 100% !important;
        width: auto !important;
        height: auto !important;
        display: block !important;
        margin: 0 !important;
    }

    #contenidoArticulo figure.image-style-inline img.none,
    .contenido figure.image-style-inline img.none {
        display: none !important;
    }

    #contenidoArticulo figure.image-style-side,
    .contenido figure.image-style-side {
        display: block !important;
        float: right !important;
        width: 50% !important;
        max-width: 400px !important;
        margin: 10px 0 10px 20px !important;
        align-items: flex-start !important;
        justify-content: flex-start !important;
        flex-direction: column !important;
        padding: 3px !important;
    }

    #contenidoArticulo figure.image-style-side img,
    .contenido figure.image-style-side img {
        width: 100% !important;
        max-width: 100% !important;
        height: auto !important;
        display: block !important;
        margin: 0 !important;
    }

    #contenidoArticulo figure.image-style-side img.none,
    .contenido figure.image-style-side img.none {
        display: none !important;
    }

    #contenidoArticulo figure.image-style-align-center,
    .contenido figure.image-style-align-center {
        display: block !important;
        width: 100% !important;
        max-width: 100% !important;
        margin: 20px auto !important;
        text-align: center !important;
        float: none !important;
    }

    #contenidoArticulo figure.image-style-align-center img,
    .contenido figure.image-style-align-center img {
        display: block !important;
        margin: 0 auto !important;
    }

    @media (max-width: 768px) {
        #contenidoArticulo figure.image-style-side,
        .contenido figure.image-style-side {
            float: none !important;
            width: 100% !important;
            max-width: 100% !important;
            margin: 20px 0 !important;
        }
    }

    .modal {
        opacity: 0!important;
        visibility: hidden!important;
    }

    .modal.mostrar {
        opacity: 1!important;
        visibility: visible!important;
    }

    @media (max-width: 480px) {
        .modal {
            width: 90vw;
            padding: 18px;
            max-height: 75vh;
        }
        
        .modal-contenido {
            width: 100%;
            justify-content: center;
            text-align: center;
        }

        .modal h2 {
            font-size: 18px;
        }

        #input-link {
            font-size: 12px;
            width: 100%;
            margin-bottom: 10px;
        }

        .copy-btn {
            font-size: 12px;
            padding: 6px 10px;
            margin: 0 auto;
            /* Centra el botón */
            display: block;
            /* Asegura que sea un bloque para centrarlo */
            width: fit-content;
            /* Ajusta el ancho al contenido */
        }

        .btn-red {
            width: 35px;
            height: 35px;
        }

        .btn-red img {
            width: 35px;
            height: 35px;
        }
    }
    /*
    body.dark .modal,
    .dark .modal {
        background: #1c1c1e;
        color: #f2efe6;
    }

    body.dark .modal h2,
    .dark .modal h2 {
        color: #ffffff;
    }

    body.dark .modal p,
    .dark .modal p {
        color: #cfcfcf;
    }

    body.dark #input-link-grupos,
    .dark #input-link-grupos {
        background-color: #363636;
        color: #ffffff;
        border: 1px solid #555555;
    }

    body.dark #input-link-grupos::placeholder,
    .dark #input-link-grupos::placeholder {
        color: #999999;
    }

    body.dark #input-link-grupos:focus,
    .dark #input-link-grupos:focus {
        border: 1px solid #F1928D;
    }

    body.dark button.close-btn,
    .dark button.close-btn {
        color: #ffffff;
    }

    body.dark button.close-btn:hover,
    .dark button.close-btn:hover {
        color: #f57d76;
    }

    body.dark .modal-contenido span,
    .dark .modal-contenido span {
        color: #cfcfcf;
    }
    */
    .modal p {
        color: black;
        font-size: 19.38px;
    }
    #input-link-grupos {
        flex-grow: 1;
        padding: 10px 30px;
        border: 1px solid #F8F8F8;
        border-radius: 20px;
        font-size: 12px;
        background-color: #F8F8F8;
        color: #848484;
        outline: none;
        min-width: 60%;
        height: 32px;
    }

    #input-link-grupos::placeholder {
        color: #848484;
    }

    #input-link-grupos:focus {
        outline: none;
        border: 1px solid #F1928D;
        transition: border 0.5s ease-in-out;
    }

    .grupos-lectura__badge-privacy {
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        color: #ffffff;
        background: #f57d76;
    }

    .grupos-lectura__badge-privacy--private {
        background: #444444;
        color: #ffffff;
    }

    #alerta-copiado {
        position: fixed;
        top: 20px;
        right: 20px;
        background: #f8a9a9;
        color: white;
        padding: 15px 20px;
        border-radius: 8px;
        box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
        font-size: 16px;
        display: flex;
        align-items: center;
        gap: 10px;
        opacity: 0;
        transition: opacity 0.5s ease-in-out;
        z-index: 9999;
    }

    .alerta-oculta {
        display: none;
    }

    #alerta-copiado.mostrar {
        opacity: 1;
        display: flex;
    }

    .icono {
        font-size: 20px;
    }


    .fade-in-progreso {
        animation: entradaFadeIn 1s forwards;
    }

    .fade-out-progreso {
        animation: salidaFadeOut 1s forwards;
    }

    @keyframes entradaFadeIn {
        from {
            opacity: 0;
        }

        to {
            opacity: 1;
        }
    }

    @keyframes salidaFadeOut {
        from {
            opacity: 1;
        }

        to {
            opacity: 0;
        }
    }
    .separator-icon {
        gap: 12px;
    }
    
    .separator-icon a.like-icon {
        margin-left: 5px; 
    }
    a.like-icon svg {
        width: 15px;      
        height: 15px;    
        flex-shrink: 0;    
    }
    body.dark textarea::placeholder {
        color: rgba(255, 255, 255, 0.3)!important;
    }
    body textarea::placeholder {
        color: rgba(0, 0, 0, 0.5)!important;
    }
    .no-scroll {
        overflow: hidden;
        height: 100vh;
    }

    .likes-full-user-follow-btn {
        transition: all 0.3s ease;
    }

    .likes-full-user-follow-btn:hover {
        background: #ea806e !important;
        color: white !important;
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(234, 128, 110, 0.3);
    }

    .likes-full-user-follow-btn:hover svg {
        fill: white !important;
    }

    @media (min-width: 1023px) and (max-width: 1200px) { .articles.horizontal {  max-width: 650px !important; }}

    @media (min-width: 885px) and (max-width: 1023px) { .articles.horizontal {  max-width: 620px !important; margin-right: 15px !important; } .articles { padding: 10px 10px 10px 10px !important; }}

    @media (min-width: 800px) and (max-width: 885px) { .articles.horizontal {  max-width: 620px !important; margin-right: 15px !important; }}

    @media (min-width: 650px) and (max-width: 800px) { .articles.horizontal {  max-width: 520px !important; margin-right: 25px !important; }}

    @media only screen and (0px <= width <= 885px) { .articles { margin-top: 0px !important; }}

    @media (min-width: 500px) and (max-width: 650px) { .articles.horizontal {  max-width: 400px !important; margin-right: 20px !important; }}

    @media (max-width: 480px) { .articles.horizontal { margin-right: 32px !important; padding-left: 40px !important; }}
    
    @media (max-width: 420px) { .articles.horizontal { margin-right: 30px !important; padding-left: 30px !important; }}

    @media (max-width: 412px) { .articles.horizontal { margin-right: 30px !important; padding-left: 30px !important; }}

    @media (max-width: 390px) { .articles.horizontal { margin-right: 25px !important; padding-left: 15px !important; }}

    @media (max-width: 380px) { .articles.horizontal { margin-right: 25px !important; padding-left: 15px !important; }}

    @media (max-width: 360px) { .articles.horizontal { margin-right: 10px !important; padding-left: 15px !important; }}

    @media (max-width: 344px) { .articles.horizontal { margin-right: 15px !important; padding-left: 15px !important; }}
    
.tags {
    margin-top: 10px;
    padding-top: 20px;
}
.tag {
    display: inline-block;
    background: #f5f5f5;
    color: #ea806e;
    border-radius: 16px;
    padding: 4px 12px;
    margin-right: 8px;
    margin-bottom: 6px;
    font-size: 15px;
    font-family: 'Poppins', sans-serif;
    font-weight: 500;
    transition: background 0.2s;
    cursor: pointer;
}
.tag:hover {
    background: #ea806e;
    color: #fff;
}
.dark .tag {
    background: #565656;
    color: #f1928d;
}
.dark .tag:hover {
    background: #f1928d;
    color: #fff;
}

.blogui-mention-box {
  position: fixed;
  z-index: 999999;
  background: #ffffff;  /* CAMBIO: de #111 a #ffffff */
  border: 1px solid #e5e7eb;  /* CAMBIO: de #2a2a2a a #e5e7eb */
  border-radius: 10px;
  box-shadow: 0 14px 28px rgba(0,0,0,.15);  /* CAMBIO: de .35 a .15 */
  overflow: hidden;
  min-width: 300px; 
  max-width: 300px; 
  max-height: 220px;
  overflow-y: auto;
  padding: 4px;
}

.blogui-mention-item{
  display: grid !important;
  grid-template-columns: 32px 1fr;   
  grid-template-rows: auto auto;     
  column-gap: 10px;
  row-gap: 6px!important;
  align-items: center;
  padding: 10px 12px !important;               
  background: #ffffff;  /* CAMBIO: de #111 a #ffffff */
  color: #333333;  /* CAMBIO: de #eee a #333333 */
  cursor: pointer;  /* NUEVO */
  user-select: none;  /* NUEVO */
}
.blogui-mention-item:hover{ background:#f3f4f6; }  /* NUEVO */
.blogui-mention-item + .blogui-mention-item{ border-top: 3px solid #e5e7eb; }  /* CAMBIO: de #3a3a3a a #e5e7eb */
.blogui-mention-item.active{ background:#f3f4f6; }  /* CAMBIO: de #1b1b1b a #f3f4f6 */

.blogui-mention-title{
  font-size: 18px;  /* CAMBIO: de 14px a 18px */
  font-weight: 700;  /* NUEVO */
  line-height: 1.3;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
  max-width: 100%;
  color: #333333 !important;  /* CAMBIO: de #eee a #333333 */
  grid-row: 1;
  grid-column: 1 / -1; 
}

/* NUEVO: Estilo para la descripción */
.blogui-mention-descripcion {
  font-size: 12px !important;
  color: #666 !important;
  margin-top: 1px !important;
  line-height: 1.3 !important;
  overflow: hidden !important;
  text-overflow: ellipsis !important;
  display: -webkit-box !important;
  -webkit-line-clamp: 2 !important;
  -webkit-box-orient: vertical !important;
  font-family: inherit !important;
  max-height: 2.6em !important;
}

.blogui-mention-item .blogui-mention {
  font-weight: bold !important;
  text-decoration: underline !important;
  font-size: 14px !important;
  line-height: 1.3 !important;
  color: #666666;  /* CAMBIO: de #eee a #666666 */
}

.blogui-mention-id{
  display: none !important;
  visibility: hidden !important;
  font-size: 0 !important;
  line-height: 0 !important;
}

.blogui-mention{
  font-weight: bold;            
  text-decoration: underline;     
  font-size: inherit;               
  line-height: inherit;
  color: #666666;  /* CAMBIO: de #eee a #666666 */
}

.ck-content .blogui-mention,
.ck-editor__editable .blogui-mention {
  font-weight: 700 !important;
  text-decoration: underline !important;
  font-size: inherit !important;
  line-height: inherit !important;
  color: #666666 !important;  /* NUEVO */
}

.ck-content .blogui-mention .blogui-mention-id,
.ck-editor__editable .blogui-mention .blogui-mention-id {
  display: none !important;
  visibility: hidden !important;
  font-size: 0 !important;
  line-height: 0 !important;
}

.blogui-mention-item {
  display: flex;
  align-items: flex-start;
  gap: 10px;
  padding: 8px 12px;
}

.blogui-mention-avatar{
  grid-row: 2;
  grid-column: 1;
  width: 32px !important;
  height: 32px !important;
  border-radius: 20%;  /* CAMBIO: de 50% a 20% */
  overflow: hidden;
}
.blogui-mention-avatar img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
}

.blogui-mention-text {
  min-width: 0;         
  display: contents !important;
  flex-direction: column;
  gap: 2px;
}

.blogui-mention-meta {
  grid-row: 2;
  grid-column: 2;
  display: flex;
  flex-direction: column;
  align-items: flex-start;
  gap: 0px !important;  /* CAMBIO: de 4px a 0px */
  overflow: hidden;
  width: 100%;
}

.blogui-mention-meta .blogui-mention-name {
  font-size: 14px;
  font-weight: 600;
  color: #333333;  /* CAMBIO: de #eee a #333333 */
  white-space: nowrap;
  margin: 0 !important;  /* NUEVO */
  line-height: 1 !important;  /* NUEVO */
}

.blogui-mention-byline {
  display: flex;
  align-items: center;
  gap: 6px; 
  font-size: 12px;
  color: #666666;  /* CAMBIO: de #bbb a #666666 */
  width: 100%;
  white-space: nowrap;
  margin: 0 !important;  /* NUEVO */
  line-height: 1 !important;  /* NUEVO */
}

.blogui-mention-user {
  font-weight: 400;
  opacity: .95;
  overflow: hidden;
  text-overflow: ellipsis; 
  font-size:12px;
  color: #666666;  /* NUEVO */
  margin: 0 !important;  /* NUEVO */
  line-height: 1 !important;  /* NUEVO */
}

.blogui-mention-followers {
  display: inline-flex;
  align-items: center;
  font-size: 11px;
  opacity: 0.8;
  color: #666666;  /* NUEVO */
}

.blogui-mention-followers svg{
  opacity: .8 !important;
}

.blogui-mention-followers .followers-number {
  font-size: 10px;    
}


.contenido a {
    text-decoration: none !important;
}

.dark #editor p a strong,
#editor p a strong {
    color: #F1928D !important;
}

#editor p a {
    text-decoration: none !important;
}

/* ========== ESTILOS DEL CORRECTOR ORTOGRÁFICO ========== */
/* Estilos para la funcionalidad de corrección ortográfica integrada */
.spell-error {
    text-decoration: none; /* ← CAMBIO: Quitar subrayado */
    border-bottom: 1px solid rgba(255, 0, 0, 0.3); /* ← CAMBIO: Línea sólida tenue */
    cursor: pointer;
    position: relative;
}

.spell-corrected {
    text-decoration: underline;
    text-decoration-color: #00ff00;
    text-decoration-style: solid;
}

.spell-ignored {
    text-decoration: none;
}

/* Overlay para marcado visual de errores ortográficos */
.spell-checker-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    pointer-events: none;
    z-index: 1;
    overflow: visible;
}

.spell-error-mark {
    position: absolute;
    pointer-events: auto;
    cursor: pointer;
    border-bottom: 1px solid rgba(255, 0, 0, 0.3); /* ← CAMBIO: Línea sólida tenue */
    background: transparent;
    display: block;
    height: 20px;
    min-width: 20px;
    z-index: 1;
}

/* Ajustes específicos para móviles */
@media (max-width: 768px) {
    .spell-checker-overlay {
        overflow: hidden !important;
        max-height: 100% !important;
        border-radius: 8px !important;
    }
    
    .spell-error-mark {
        max-width: calc(100% - 4px) !important;
        overflow: hidden !important;
        word-wrap: break-word !important;
        white-space: nowrap !important;
    }
    
    /* Asegurar que el contenedor del editor tenga overflow hidden */
    .contText {
        overflow: hidden !important;
        position: relative !important;
    }
    
    #editor {
        overflow: hidden !important;
        position: relative !important;
    }
}

/* Ajustes para pantallas muy pequeñas */
@media (max-width: 480px) {
    .spell-checker-overlay {
        border-radius: 6px !important;
    }
    
    .spell-error-mark {
        max-width: calc(100% - 2px) !important;
        height: 18px !important;
    }
}

/* Menú contextual con sugerencias de corrección ortográfica */
.spell-suggestions-menu {
    background: #ffffff;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    padding: 4px 0;
    min-width: 150px;
    max-width: 250px;
    font-family: 'Roboto', sans-serif;
    font-size: 14px;
    z-index: 10000;
}

.spell-suggestion-option {
    padding: 8px 16px;
    cursor: pointer;
    transition: background-color 0.2s ease;
    color: #333;
}

.spell-suggestion-option:hover {
    background-color: #f5f5f5;
}

.spell-suggestion-option.ignore-option {
    border-top: 1px solid #e0e0e0;
    color: #666;
    font-style: italic;
}

.spell-suggestion-option.ignore-option:hover {
    background-color: #fff3cd;
}

/* Contador flotante que muestra el número de errores ortográficos encontrados */
.spell-error-count {
    position: fixed;
    bottom: 80px;
    right: 20px;
    background: #ff4444;
    color: white;
    padding: 8px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
    z-index: 1000;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
}

/* Asegurar que esté oculto también en pantallas muy pequeñas */
@media (max-width: 480px) {
    .spell-error-count {
        display: none !important;
        visibility: hidden !important;
        opacity: 0 !important;
        pointer-events: none !important;
    }
}

/* ========== MODAL INTERACTIVO DE CORRECCIÓN ORTOGRÁFICA ========== */
/* Estilos para el modal personalizado que permite aplicar correcciones */
.suggestion-btn {
    transition: all 0.2s ease;
}

.suggestion-btn:hover {
    background: #0056b3 !important;
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(0,0,0,0.2);
}

.ignore-btn {
    transition: all 0.2s ease;
}

.ignore-btn:hover {
    background: #5a6268 !important;
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(0,0,0,0.2);
}

.error-item {
    transition: all 0.3s ease;
}

.error-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    border-color: #F1928D !important;
}

/* Modal principal del corrector ortográfico con fondo gris y animaciones */
.spell-modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    z-index: 9999;
    display: flex;
    justify-content: center;
    align-items: center;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s ease;
}

.spell-modal.show {
    opacity: 1;
    visibility: visible;
}

/* Ocultar modal temporalmente durante confirmaciones de SweetAlert2 para evitar conflictos de z-index */
.spell-modal.confirmation-mode {
    z-index: 1;
    opacity: 0.3;
    pointer-events: none;
}

.spell-modal-content {
    background: #f5f5f5;
    border-radius: 12px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    max-width: 700px;
    width: 90%;
    max-height: 80vh;
    overflow: hidden;
    transform: scale(0.9);
    transition: transform 0.3s ease;
}

.spell-modal.show .spell-modal-content {
    transform: scale(1);
}

.spell-modal-header {
    padding: 20px 24px;
    border-bottom: 1px solid #e5e7eb;
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #f5f5f5;
}

.spell-modal-header h3 {
    margin: 0;
    color: #1f2937;
    font-size: 18px;
    font-weight: 600;
}

.spell-modal-close {
    background: none;
    border: none;
    font-size: 24px;
    color: #6b7280;
    cursor: pointer;
    padding: 0;
    width: 30px;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    transition: all 0.2s ease;
}

.spell-modal-close:hover {
    background: #e5e7eb;
    color: #374151;
}

.spell-modal-body {
    padding: 24px;
    max-height: 400px;
    overflow-y: auto;
}

.spell-errors-list {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.spell-error-item {
    padding: 16px;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    background: #f5f5f5;
    transition: all 0.2s ease;
}

.spell-error-item:hover {
    border-color: #F1928D;
    box-shadow: 0 2px 8px rgba(241, 146, 141, 0.1);
}

.spell-error-word {
    font-size: 16px;
    font-weight: 600;
    color: #dc2626;
    margin-bottom: 8px;
}

.spell-error-suggestions {
    margin-bottom: 12px;
}

.spell-error-suggestions-label {
    font-size: 12px;
    color: #6b7280;
    font-weight: 500;
    margin-bottom: 6px;
    display: block;
}

.spell-suggestion-buttons {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
}

.spell-suggestion-btn {
    background-color: #F1928D;
    color: white;
    border: none;
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 12px;
    cursor: pointer;
    transition: all 0.2s ease;
    position: relative;
    overflow: hidden;
}

.spell-suggestion-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.5s;
}

.spell-suggestion-btn:hover::before {
    left: 100%;
}

.spell-suggestion-btn:hover {
    background-color: #e07a6b;
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(241, 146, 141, 0.3);
}

.spell-ignore-btn {
    background-color: #6b7280;
    color: white;
    border: none;
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 12px;
    cursor: pointer;
    transition: all 0.2s ease;
    position: relative;
    overflow: hidden;
}

.spell-ignore-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.5s;
}

.spell-ignore-btn:hover::before {
    left: 100%;
}

.spell-ignore-btn:hover {
    background-color: #4b5563;
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(107, 114, 128, 0.3);
}

.spell-modal-footer {
    padding: 20px 24px;
    border-top: 1px solid #e5e7eb;
    display: flex;
    justify-content: flex-end;
    gap: 12px;
    background: #f5f5f5;
}

/* Botones del modal con diseño consistente usando el estilo semi-round del editor */
.spell-btn {
    padding: 10px 20px;
    border: none;
    border-radius: 6px;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s ease;
    position: relative;
    overflow: hidden;
}

.spell-btn::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.5s;
}

.spell-btn:hover::before {
    left: 100%;
}

.spell-btn-primary {
    background-color: #F1928D;
    color: white;
}

.spell-btn-primary:hover {
    background-color: #e07a6b;
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(241, 146, 141, 0.3);
}

.spell-btn-secondary {
    background-color: #6b7280;
    color: white;
}

.spell-btn-secondary:hover {
    background-color: #4b5563;
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(107, 114, 128, 0.3);
}

.spell-btn-success {
    background-color: #10b981;
    color: white;
}

.spell-btn-success:hover {
    background-color: #059669;
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(16, 185, 129, 0.3);
}

/* Forzar visibilidad del botón "Aplicar todas las correcciones" para evitar problemas de CSS */
#spell-apply-all {
    display: inline-block !important;
    visibility: visible !important;
    opacity: 1 !important;
}

/* ========== MODO OSCURO DEL CORRECTOR ORTOGRÁFICO ========== */
/* Adaptación de colores para el tema oscuro del sitio */
body.dark .spell-modal-content {
    background: #363636;
    color: #f9fafb;
}

body.dark .spell-modal-header {
    background: #363636;
    border-bottom-color: #374151;
}

body.dark .spell-modal-header h3 {
    color: #f9fafb;
}

body.dark .spell-modal-close {
    color: #9ca3af;
}

body.dark .spell-modal-close:hover {
    background: #374151;
    color: #f9fafb;
}

body.dark .spell-error-item {
    background: #363636;
    border-color: #374151;
}

body.dark .spell-error-item:hover {
    border-color: #F1928D;
}

body.dark .spell-error-word {
    color: #fca5a5;
}

body.dark .spell-error-suggestions-label {
    color: #9ca3af;
}

body.dark .spell-modal-footer {
    background: #363636;
    border-top-color: #374151;
}

/* Modo oscuro */
body.dark .spell-suggestions-menu {
    background: #2d2d2d;
    border-color: #555;
    color: #fff;
}

body.dark .spell-suggestion-option {
    color: #fff;
}

body.dark .spell-suggestion-option:hover {
    background-color: #404040;
}

body.dark .spell-suggestion-option.ignore-option {
    border-top-color: #555;
    color: #ccc;
}

body.dark .spell-suggestion-option.ignore-option:hover {
    background-color: #4a3c00;
}

/* ========== MEDIA QUERIES PARA MÓVILES ========== */
/* Ajustes específicos para el corrector ortográfico en móviles */
@media (max-width: 768px) {
    /* Asegurar que el header esté siempre por encima */
    .nav-main {
        z-index: 1000 !important;
    }
    
    /* Mejorar la visualización del contenido en móviles */
    #contenidoArticulo {
        position: relative;
        z-index: 1;
        overflow: visible;
        word-wrap: break-word;
        white-space: normal;
    }
    
    #editor {
        position: relative;
        z-index: 1;
        overflow: visible;
        word-wrap: break-word;
        white-space: normal;
    }
    
    /* Asegurar que el overlay no interfiera con el contenido */
    .spell-checker-overlay {
        z-index: 1;
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
    }
    
    .spell-error-mark {
        z-index: 1;
        position: absolute;
    }
}

@media (max-width: 480px) {
    /* Ajustes adicionales para pantallas muy pequeñas */
    .spell-error-mark {
        min-width: 15px;
        height: 15px;
    }
    
    /* Asegurar que el contenido se vea completo */
    .contenido {
        overflow: visible !important;
        word-wrap: break-word;
        white-space: normal;
        line-height: 1.5;
    }
    
    #contenidoArticulo {
        overflow: visible !important;
        word-wrap: break-word;
        white-space: normal;
        line-height: 1.5;
    }
    
    #editor {
        overflow: visible !important;
        word-wrap: break-word;
        white-space: normal;
        line-height: 1.5;
    }

    .editor-buttons button {
        padding: 0 8px;
        margin: 0 2px !important;
    }
}

.lucide-flag, .article__separator-icons .lucide-flag{
    width: 16px !important;
    height: 16px !important;
    fill: #333333 !important;
}

.dark .lucide-flag, .dark .article__separator-icons .lucide-flag, .dark .sidebar__crear .lucide-flag, .dark .sidebar__crear .lucide-back{
    fill: #333333 !important;
}
/* ========== ESTILOS PARA SECCIÓN DE CHALLENGES ========== */
.writing-mode .container__crear__articulo {
    margin-top: -5px !important;
    transition: margin-top 0.4s ease;
    position: relative;
    top: 0 !important;
}

.challenges-section {
    margin: 10px 0;
    padding: 8px 15px;
    background-color: rgba(241, 146, 141, 0.1);
    border-radius: 8px;
    border-left: 3px solid #F1928D;
    position: relative;
}

    .no-challenges {
        text-align: center;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding-right: 30px;
    }
    
    .no-challenges .close-challenges-btn {
        position: absolute;
        right: 0;
        top: 50%;
        transform: translateY(-50%);
    }

.no-challenges-text {
    color: #666666;
    font-size: 16px !important;
    margin: 0;
    line-height: 1.3;
}

.dark .no-challenges-text {
    color: #CCCCCC!important;
}

.challenges-link {
    color: #F1928D;
    text-decoration: none;
    font-weight: 600;
    transition: color 0.3s ease;
}

.challenges-link:hover {
    color: #e07a75;
    text-decoration: underline;
}

.user-challenges {
    display: flex;
    align-items: center;
    justify-content: space-between;
    text-align: left;
}

.challenges-content {
    display: flex;
    align-items: center;
    gap: 10px;
    flex: 1;
}

.challenges-label {
    color: #F1928D;
    font-size: 12px;
    font-weight: 600;
    margin: 0;
    white-space: nowrap;
}

.challenge-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.challenge-tag {
    background-color: #F1928D;
    color: white;
    padding: 3px 10px;
    border-radius: 15px;
    font-size: 11px;
    font-weight: 600;
    cursor: help;
    transition: all 0.3s ease;
}

.challenge-tag:hover {
    background-color: #e07a75;
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(241, 146, 141, 0.3);
}

.article-challenge {
    text-align: center;
    margin-top: 8px;
    padding-top: 8px;
    border-top: 1px solid rgba(241, 146, 141, 0.3);
}

.article-challenge-text {
    color: #F1928D;
    font-size: 13px;
    font-weight: 600;
    margin: 0;
}

.article-challenge .challenge-tag {
    background-color: rgba(241, 146, 141, 0.2);
    color: #F1928D;
    border: 1px solid #F1928D;
}

.close-challenges-btn {
    background: none;
    border: none;
    color: #666666;
    font-size: 18px;
    font-weight: bold;
    cursor: pointer;
    padding: 4px;
    border-radius: 50%;
    width: 24px;
    height: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
    margin-left: 10px;
    line-height: 1;
}

.dark .close-challenges-btn {
    color: #CCCCCC!important;
}

.close-challenges-btn:hover {
    background-color: rgba(241, 146, 141, 0.2);
    color: #F1928D;
}

.winner-article-banner {
    background: #F1928D;
    color: white;
    padding: 12px 0;
    width: 100%;
    position: fixed;
    top: 80px;
    left: 0;
    z-index: 997;
    box-shadow: 0 2px 8px rgba(139, 69, 69, 0.3);
    animation: slideDown 0.5s ease-out;
}

.winner-article-close-container {
    position: relative;
    z-index: 998;
}

@keyframes slideDown {
    from {
        transform: translateY(-100%);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}

.winner-article-banner-content {
    max-width: 1200px;
    margin: 0 auto;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 20px;
}

.winner-article-banner-text {
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 16px;
    font-weight: 500;
    line-height: 1.6;
}

.winner-article-icon {
    flex-shrink: 0;
    opacity: 0.9;
    animation: trophy-bounce 2s ease-in-out infinite;
}

@keyframes trophy-bounce {
    0%, 100% {
        transform: translateY(0);
    }
    50% {
        transform: translateY(-5px);
    }
}

.winner-article-link-banner {
    color: white;
    text-decoration: none;
    font-weight: 700;
    padding: 4px 12px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 15px;
    transition: all 0.3s ease;
    border: 1px solid rgba(255, 255, 255, 0.3);
    white-space: nowrap;
    display: inline-block;
}

.winner-article-link-banner:hover {
    background: rgba(255, 255, 255, 0.3);
    border-color: white;
    color: #FFF;
    text-decoration: none;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
}

.winner-article-close {
    background: none !important;
    border: none !important;
    color: white !important;
    cursor: pointer !important;
    padding: 8px !important;
    border-radius: 50% !important;
    transition: all 0.2s ease !important;
}

.winner-article-close:hover {
    transform: scale(1.1) !important;
    background-color: rgba(255, 255, 255, 0.2) !important;
}

.winner-article-close svg {
    fill: white !important;
    color: white !important;
}

@media only screen and (max-width: 768px) {
    .winner-article-banner span, .winner-article-banner strong {
        font-size: 12px !important;
        line-height: 20px;
    }

    .winner-article-banner-content {
        padding: 0 15px;
        gap: 10px;
        flex-direction: row;
    }

    .winner-article-banner-text {
        font-size: 13px;
        gap: 6px;
        flex: 1;
    }

    .winner-article-icon {
        font-size: 18px;
    }

    .winner-article-link-banner {
        font-size: 12px;
        padding: 3px 10px;
        white-space: nowrap;
    }

    .winner-article-close {
        padding: 4px !important;
    }

    .winner-article-close-container {
        position: relative !important;
        z-index: 998 !important;
    }

    .winner-banner-dropdown {
        position: absolute !important;
        top: calc(100% + 8px) !important;
        right: 0 !important;
        bottom: auto !important;
        left: auto !important;
        min-width: 180px !important;
        max-width: calc(100vw - 30px) !important;
        z-index: 999 !important;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.3) !important;
    }
}

.pink-article .winner-article-banner {
    background: #ffffff;
    color: #f1928d;
}

.pink-article .winner-article-banner-text {
    color: #F1928D;
}

.pink-article .winner-article-banner-text strong {
    color: #F1928D;
}

.pink-article .winner-article-link-banner {
    background: #F1928D;
    color: #ffffff;
    border: 1px solid #F1928D;
}

.pink-article .winner-article-link-banner:hover {
    background: #e07a75;
    border-color: #e07a75;
    color: #ffffff;
}

.pink-article .winner-article-close {
    color: #F1928D !important;
}

.pink-article .winner-article-close:hover {
    background-color: rgba(241, 146, 141, 0.1) !important;
}

.pink-article .winner-article-close svg {
    fill: #F1928D !important;
    color: #F1928D !important;
}

.winner-banner-dropdown {
    position: absolute;
    top: calc(100% + 8px);
    right: 0;
    background: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    min-width: 180px;
    overflow: hidden;
    z-index: 1000;
    animation: fadeInUp 0.2s ease-out;
}

.dark .winner-banner-dropdown {
    background: #363636;
    border-color: #555;
}

.pink-article .winner-banner-dropdown {
    background: #ffffff;
    border-color: #e5e7eb;
}

.dark .pink-article .winner-banner-dropdown {
    background: #363636;
    border-color: #555;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(8px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.winner-banner-dropdown-item {
    display: block;
    width: 100%;
    padding: 10px 16px;
    text-align: left;
    background: none;
    border: none;
    color: #333333;
    font-size: 14px;
    cursor: pointer;
    transition: background-color 0.2s ease;
    font-family: Inter, ui-sans-serif, system-ui, sans-serif;
}

.winner-banner-dropdown-item:hover {
    background-color: #f5f5f5;
}

.dark .winner-banner-dropdown-item {
    color: #e5e5e5;
}

.dark .winner-banner-dropdown-item:hover {
    background-color: #444444;
}

.pink-article .winner-banner-dropdown-item {
    color: #333333;
}

.pink-article .winner-banner-dropdown-item:hover {
    background-color: #f5f5f5;
}

.dark .pink-article .winner-banner-dropdown-item {
    color: #e5e5e5;
}

.dark .pink-article .winner-banner-dropdown-item:hover {
    background-color: #444444;
}

.winner-banner-dropdown-item:not(:last-child) {
    border-bottom: 1px solid #e5e7eb;
}

.dark .winner-banner-dropdown-item:not(:last-child) {
    border-bottom-color: #555;
}

.pink-article .winner-banner-dropdown-item:not(:last-child) {
    border-bottom-color: #e5e7eb;
}

.dark .pink-article .winner-banner-dropdown-item:not(:last-child) {
    border-bottom-color: #555;
}

.article__header h5.titulo-largo {
    font-size: 50px !important;
    text-wrap: balance;
}

@media (max-width: 1023px) {
    .article__header h5.titulo-largo {
        font-size: 40px !important;
    }

    .article__header p.descripcion-larga {
        font-size: 16px !important;
    }

    .article__header.descripcion-larga span {
        font-size: 15px !important;
    }
}

@media (max-width: 883px) {
    .article__header h5.titulo-largo {
        font-size: 28px !important;
    }

    .article__header p.descripcion-larga {
        font-size: 14px !important;
    }

    .article__header.descripcion-larga span {
        font-size: 12px !important;
    }
}

div.swal2-popup.swal2-custom-popup {
    background-color: #F1928D !important;
    color: #ffffff !important;
    border: none !important;
}

div.swal2-popup.swal2-custom-popup .swal2-title,
div.swal2-popup.swal2-custom-popup .swal2-html-container {
    color: #ffffff !important;
}

div.swal2-popup.swal2-custom-popup .swal2-icon.swal2-error {
    border-color: #ffffff !important;
}

div.swal2-popup.swal2-custom-popup .swal2-icon.swal2-error .swal2-x-mark-line-left,
div.swal2-popup.swal2-custom-popup .swal2-icon.swal2-error .swal2-x-mark-line-right {
    background-color: #ffffff !important;
}
</style>
<script src="assets/hyphenopoly/Hyphenopoly_Loader.js"></script> <!-- lIBRERIA PARA LOS GUIONES -->
<script src='<?php echo $ref_rel ?>assets/js/rangy/rangy-core.js'></script>
<script src='<?php echo $ref_rel ?>assets/js/rangy/rangy-classapplier.js'></script>
<script src='<?php echo $ref_rel ?>assets/js/rangy/rangy-highlighter.js'></script>
<script src='<?php echo $ref_rel ?>assets/js/rangy/rangy-selectionsaverestore.js'></script>
<script src='<?php echo $ref_rel ?>assets/js/rangy/rangy-serializer.js'></script>
<script src='<?php echo $ref_rel ?>assets/js/rangy/rangy-textrange.js'></script>
<?php include_once $ref_rel . "extra-data.php"; ?>

<div id="contenido-loader" class="cargando-message">
    <div class="loader-content">
        <img src="<?php echo $ref_rel; ?>assets/images/logo.png" alt="Blogui" class="loader-logo">
        <span>Cargando... <div class="loader"></div></span>
    </div>
</div>
<script>const REF_REL = "<?php echo $ref_rel ?>";</script>
<main 
    id="app-articulo"
    :class="['todo', showModal ? 'modal-open' : '', { 'pink-article': articulo.destacado == 1 && edit == false }, 'writing-mode']" v-cloak
    class="hidden-contenido"
    style="display: flex; flex-direction: column; align-items: center; margin-top: 101px;">
    <!-- <div id="alerta-copiado" class="alerta-oculta">
        <span class="icono">✔</span>
        <strong>CORRECTO</strong> Enlace copiado with éxito
    </div>  -->
    <?php include_once $ref_rel . "menu-lateral.php"; ?>
    <!-- Div del progreso de lectura-->
    <?php if (!empty($_SESSION['login_blogui']) && $_SESSION['login_blogui'] == true): ?>
        <div id="reading-progress" v-if="!edit">0%</div>
    <?php endif ?>
    <?php
    if (!isset($_REQUEST["id"])) {
        echo "<script>window.location.replace('" . $ref_rel . "')</script>";
    }
    if (isset($_REQUEST["edit"]) && $_REQUEST["edit"] == 'true'): ?>
        <div class="perfil-titulo" style="z-index: 2; opacity: 0; transform: translateY(-30px); pointer-events: none;">
            <h1>Mi Blogui<span>.</span></h1>
            <div class="perfil-separador"></div>
        </div>
        <?php include_once $ref_rel . "menu-lateral.php"; ?>
        <!-- ==== START EDITOR ARTICULO ==== -->
        <section class="container__crear__articulo" style="margin-top: 20px;">

            <!-- ========== SECCIÓN DE CHALLENGES ========== -->
            <div class="challenges-section" v-show="!challengesSectionHidden">
                <!-- Si no está inscrito a ningún challenge -->
                <div v-if="userChallenges.length === 0" class="no-challenges">
                    <p class="no-challenges-text">
                        ¿No sabes qué escribir? Revisa nuestros 
                        <a href="./challenges" class="challenges-link">Blogui Challenges</a> 
                        para inspirarte
                    </p>
                    <button class="close-challenges-btn" @click="hideChallengesSection" title="Ocultar">
                        ×
                    </button>
                </div>
                
                <!-- Si está inscrito a challenges -->
                <div v-else class="user-challenges">
                    <div class="challenges-content">
                        <p class="challenges-label">Estás participando en:</p>
                        <div class="challenge-tags">
                            <span 
                                v-for="challenge in userChallenges" 
                                :key="challenge.ID"
                                class="challenge-tag"
                                :title="challenge.DESCRIPCION"
                                data-toggle="tooltip"
                                data-placement="top"
                            >
                                {{ challenge.TAG }}
                            </span>
                        </div>
                    </div>
                    <button class="close-challenges-btn" @click="hideChallengesSection" title="Ocultar">
                        ×
                    </button>
                </div>
                
                <!-- Si el artículo ya participa en un challenge -->
                <div v-if="articleChallenge" class="article-challenge">
                    <p class="article-challenge-text">
                        Este artículo está publicado en el Challenge 
                        <span class="challenge-tag">{{ articleChallenge.TAG }}</span>
                    </p>
                </div>
            </div>

            <textarea class="font-tinos articulo__input articulo__input_titulo" style="padding: 10px 15px; margin: 0px; min-height: 1em;" maxlength="140" placeholder="Título de tu Blogui aquí" v-model="articulo.titulo" @input="autoResize($event)" rows="1" id="titulo-blogui-textArea"></textarea>
            <!-- <div class="perfil-separador"></div> -->
            <!-- <div style="height: 20px;"></div>
            <div v-if="textareaRows >= 2" style="height: 10px;"></div> -->
            <textarea class="font-tinos articulo__input articulo__input_titulo articulo__descripcion caja_descipcion" style="padding: 15px; margin: 0px; min-height: 2em;" maxlength="255" placeholder="Breve descripción de tu Blogui aquí" v-model="articulo.descripcion" rows="1" @input="autoResize($event)" id="descripcion-blogui-textArea"></textarea>
            <!-- <div class="perfil-separador"></div> -->
            <!-- <div style="height: 20px;"></div> -->
            <div class="contText" id="contText">
                <!-- div de texto remarcado con errores -->
                <!-- <div id="highlightedText" class="font-tinos articulo__input articulo__descripcion margen-lista"></div> -->
                <div id="editor" class="font-tinos articulo__input articulo__descripcion margen-lista" contenteditable="true" spellcheck="false" data-placeholder="Empieza a escribir tu blogui aquí; tu mejor anécdota es una excelente idea para un blogui."></div>
            </div>

            <!-- === MODAL DE CORRECCIÓN ORTOGRÁFICA === -->
            <div id="spell-checker-modal" class="spell-modal" style="display: none;">
                <div class="spell-modal-content">
                    <div class="spell-modal-header">
                        <h3 id="spell-modal-title">Errores ortográficos encontrados</h3>
                        <button id="spell-modal-close" class="spell-modal-close">&times;</button>
                    </div>
                    <div class="spell-modal-body">
                        <div id="spell-errors-list" class="spell-errors-list">
                            <!-- Los errores se cargarán aquí dinámicamente -->
                        </div>
                    </div>
                    <div class="spell-modal-footer">
                        <button id="spell-apply-all" class="spell-btn spell-btn-primary">
                            <span class="icon-button">
                                Aplicar todas las correcciones
                            </span>
                        </button>
                        <button id="spell-ignore-all" class="spell-btn spell-btn-secondary">
                            <span class="icon-button">
                                Ignorar todos
                            </span>
                        </button>
                        <button id="spell-modal-close-btn" class="spell-btn spell-btn-primary">
                            <span class="icon-button">
                                Cerrar
                            </span>
                        </button>
                    </div>
                </div>
            </div>

            <div class="editor-buttons">
                <button @click="validarYProcesar(0)" class="semi-round boton-color" href="<?php echo $ref_rel ?>">
                    <span class="icon-button">
                        Borrador
                    </span>
                </button>
                <button @click="validarYProcesar(1)" class="semi-round" style="background-color: rgb(231, 112, 105); color: rgb(204, 204, 204);" href="<?php echo $ref_rel ?>">
                    <span class="icon-button">
                        Actualizar
                    </span>
                </button>
                <button 
                    class="semi-round boton-color disabled" 
                    disabled
                    title="No puedes programar Bloguis ya publicados"
                    href="<?php echo $ref_rel ?>">
                    <span class="icon-button">
                        Programar
                    </span>
                </button>
                <button @click="revisarOrtografia" class="semi-round" style="background-color: #F1928D; color: #CCCCCC" href="<?php echo $ref_rel ?>">
                    <span class="icon-button" style="color:#fff;">
                        Revisar
                    </span>
                </button>
            </div>
        </section>

        <div v-if="this.showModal" class="view-programar" :class="{ 'modal-ready': showModal }">
            <div class="card-programar">
                <p class="title">Programar Publicación</p>
                <p class="descripcion">¡Prepara tus ideas y compártelas con el mundo! <br>
                    Con la programación de publicaciones, puedes liberarte para enfocarte en crear más contenido mientras tu blogui sigue creciendo. </p>
                <div class="inputs-programar">
                    <input type="date" v-model="strFecha">
                    <select v-model="strHora">
                        <option value="" disabled selected>Hora</option>
                        <option v-for="hora in listaHoras" :key="hora" :value="hora">{{ hora }}</option>
                    </select>

                </div>
                <div class="buttons-programar">
                    <input v-on:click="disposeModal" class="large-button semi-round" type="button" value="Cancelar" />
                    <!--<input v-on:click="validarYProcesar(-1)" class="large-button semi-round" type="button" value="Programar" style="background-color: #F1928D;" />-->
                    
                    <input v-on:click="guardarBlog(-1)" class="large-button semi-round" type="button" value="Programar" style="background-color: #F1928D;" />
                    <!--<input v-on:click="validarYProcesar(-1)" class="large-button semi-round" type="button" value="Programar" style="background-color: #F1928D;" />-->
                </div>
            </div>
        </div>
        <!-- Modal Extra data -->
        <modal-extra-data :call-back="callBackExtraData" :article="articulo" />
        <script type="module" src="<?php echo $ref_rel ?>assets/js/simple_compresor.js"></script>
        <script type="module" src="<?php echo $ref_rel ?>assets/js/editor.js"></script>
        <!-- Javascript para errores Ortográficos -->
        <!-- <script type="module" src="./assets/js/nspell.js"></script> -->
         <!-- ========== SCRIPT DEL CORRECTOR ORTOGRÁFICO ========== -->
        <script type="module" src="<?php echo $ref_rel ?>assets/js/nspell.js"></script>
        <!-- ==== END EDITOR ARTICULO -->
    <?php else: ?>
        <!-- Banner de Artículo Ganador -->
        <div v-if="showWinnerBanner && winnerBannerData" class="winner-article-banner">
            <div class="winner-article-banner-content">
                <div class="winner-article-banner-text">
                    <span class="winner-article-icon">{{ winnerBannerDynamic && winnerBannerDynamic.ICONO ? winnerBannerDynamic.ICONO : '🏆' }}</span>
                    <span>
                        <span v-if="winnerBannerText" v-html="winnerBannerText"></span>
                        <span v-else>
                            ¡Este texto ganó en <strong>{{winnerBannerData.CHALLENGE_TITULO}}</strong><span v-if="((winnerBannerData.CHALLENGE_TITULO || '').trim()).slice(-1) !== '!'">!</span> Descubre más publicaciones participantes.
                        </span>
                        <a v-if="winnerBannerDynamic && winnerBannerDynamic.TEXTO_BOTON && winnerBannerDynamic.TEXTO_BOTON.trim()" :href="winnerBannerDynamic.URL_BOTON ? (winnerBannerDynamic.URL_BOTON.startsWith('http') || winnerBannerDynamic.URL_BOTON.startsWith('/') ? winnerBannerDynamic.URL_BOTON : './' + winnerBannerDynamic.URL_BOTON) : './inicio?tag=' + (winnerBannerData.CHALLENGE_TAG ? winnerBannerData.CHALLENGE_TAG.replace('#', '') : '')" class="winner-article-link-banner">
                            {{ winnerBannerDynamic.TEXTO_BOTON }}
                        </a>
                        <a v-else-if="!winnerBannerDynamic || !winnerBannerDynamic.TEXTO_BOTON || !winnerBannerDynamic.TEXTO_BOTON.trim()" :href="'./inicio?tag=' + (winnerBannerData.CHALLENGE_TAG ? winnerBannerData.CHALLENGE_TAG.replace('#', '') : '')" class="winner-article-link-banner">
                            Ver publicaciones
                        </a>
                    </span>
                </div>
                <div class="winner-article-close-container" style="position: relative;">
                    <button @click="toggleWinnerBannerDropdown" class="winner-article-close" aria-label="Opciones del banner">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/>
                        </svg>
                    </button>
                    <div v-if="showWinnerBannerDropdown" class="winner-banner-dropdown" @click.stop>
                        <button @click="hideWinnerBannerTemporarily" class="winner-banner-dropdown-item">
                            Ocultar temporalmente
                        </button>
                        <button @click="hideWinnerBannerPermanently" class="winner-banner-dropdown-item">
                            No volver a mostrar
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- <p class="estilo-data-articulo">Un blogui de {{this.author.nombre}} | Publicado el {{this.articulo.fechaPub}}</p> -->
        <section class="article" style="position:relative" v-cloak>
            <div class="article__header" :class="headerDescripcionLargaClass">
                <div class="categoria-badge-container">
                    <!-- <div class="categoria-badge" v-if="articulo.ia == 1">
                        <span style="font-size: 11px;">Artículo asistido con IA</span>
                    </div> -->
                    <div class="categoria-badge" v-if="articulo.categoria_nombre">
                        <span style="font-size: 11px;">{{ articulo.categoria_nombre }}</span>
                    </div>
                    <div class="categoria-badge" v-if="articleChallenge && articleChallenge.TAG">
                        <span style="font-size: 11px;">Participando en BloguiChallenge {{ articleChallenge.TAG.startsWith('#') ? articleChallenge.TAG : '#' + articleChallenge.TAG }}</span>
                    </div>
                    <!-- <div class="categoria-badge menores-badge" v-if="articulo.is_suitable != 1">
                        <span style="font-size: 11px;">+18</span>
                    </div> -->
                </div>
                <h5 id="tituloArticulo" :class="tituloLargoClass" style="margin-bottom: 0px; font-family: 'Tinos';">{{ this.articulo.titulo }}</h5>
                <p id="descripcionArticulo" :class="descripcionLargaClass" style="margin-top: 5px; font-family: 'Tinos';">{{ descripcionRecortada}}</p>
                <span style="font-size: 11.76px;">{{ this.articulo.fechaPub }}</span>
                <span style="font-size: 11.76px; margin: 0 4px;">•</span>
                <span style="font-size: 11.76px;">{{ this.articulo.time === 0 ? 1 : this.articulo.time }} min lectura</span>
                <span style="font-size: 11.76px; margin: 0 4px;" v-if="articulo.fechaEd">•</span>
                <!-- <span style="font-size: 11.76px; color: gray;">{{ this.articulo.fechaMod }}</span>   fecha modificacion cambio -->
                <span style="font-size: 11.76px; color: gray;" :style="{ color: articulo.destacado == 1 ? '#333333' : 'gray' }">{{ this.articulo.fechaEd }}</span>  <!-- fecha edicion cambio -->
            </div>
            <div class="user-info">
                <div class="user-info__left">
                    <p @click="perfilURL(articulo)" style="cursor:pointer">
                        <img :src="articulo.fotoPerfil || './assets/images/perfil.svg'" alt="Foto de perfil de usuario" class="image-input image-input-outline">
                    </p>
                </div>
                <div class="user-info__right">
                    <h6 class="user_name" style="font-family: 'Tinos'; margin-top: 0px;" >
                        <a @click="perfilURL(articulo)" style="font-size: 16px; text-decoration: none; color: inherit;cursor:pointer;">
                            {{ this.author.nombre }}
                            <img v-if="this.author.verificado" src="<?php echo $ref_rel; ?>assets/images/verified_icon.svg" class="insignia-verificado" alt="Insignia" style="height: 16px; width: 16px; margin-left: 4px; vertical-align: middle;">
                        </a>
                        <span style="font-size: 11.76px; margin: 0 4px;">•</span>
                        <span style="font-size: 11.76px;">{{this.author.seguidores}} {{this.author.seguidores > 1 ? 'seguidores' : this.author.seguidores == 1 ? 'seguidor' : 'seguidores'}}</span>

                    </h6>
                    <p class="user_biografia" style="font-family: 'Tinos';">{{this.author.biografia}}</p>
                </div>
                <?php if (!empty($_SESSION['login_blogui']) && $_SESSION['login_blogui'] == true): ?>
                    <div class="user-info__right2">
                        <div class="dropdown" v-if="isAuthor === false">
                            <button v-on:click="unfollowUser()" v-if="seguido" class="info-item">Siguiendo</button>
                            <button v-if="!seguido" v-on:click="followUser()" class="info-item">Seguir</button>
                        </div>
                    </div>
                <?php endif ?>
            </div>
            <div class="article__separator article_color">
                <div class="article__separator-icons">
                    <div class="separator-icon separator-icon-color">
                        <div class="footer-article">
                            <div class="social-icons">
                                <a href="#" alt="Reading Time">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                        stroke-linejoin="round" class="lucide lucide-time">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <polyline points="12 6 12 12 16 14"></polyline>
                                    </svg>
                                    <span class="footer-text">{{this.articulo.time === 0?1:this.articulo.time}}
                                        <span id="palabra-min" class="footer-text">min</span>
                                    </span>
                                </a>

                                <!-- Views with eye icon -->
                                <a href="#" alt="Views" class="views-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                        stroke-linejoin="round" class="lucide lucide-view">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>
                                    <span class="footer-text">{{this.articulo.vistas}}</span>
                                </a>
                            </div>
                        </div>
                        <!-- BOTÓN DE LIKES MODIFICADO -->
                        <div class="likes-container" style="position: relative; display: inline-block;z-index: 1;">
                            <!-- Botón de Like (mantiene funcionalidad original) -->
                            <a @click.prevent="toggleLike(articulo.id)" 
                                :class="['icon', 'like-icon', likedComputed ? 'liked' : '']" 
                                style="cursor: pointer; display: flex; align-items: center; gap: 5px; text-decoration: none; color: inherit;" 
                                alt="Like Icon">
                                
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24"
                                    stroke="#ffffff" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-heart">
                                    <path class="iconos-responsive" 
                                        :class="{ 'liked': likedComputed }" 
                                        d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                                </svg>
                                
                                <!-- Contador de likes con eventos de hover y click -->
                                <span class="likes-text" :style="likesComputed > 0 ? 'text-decoration: underline !important;' : ''"
                                    @click.stop="abrirModalLikes">
                                    {{likesComputed}}
                                </span>
                            </a>

                            <!-- Preview de likes comentada para que no se vea en el artículo                             
                            <div v-if="showLikesPreview && likesPreviewUsers.length > 0" 
                                class="likes-preview-tooltip"
                                style="position: absolute; top: 100%; left: 50%; transform: translateX(-50%) translateY(12px); 
                                        background: white; border: 1px solid #ddd; border-radius: 8px; padding: 12px; 
                                        box-shadow: 0 4px 12px rgba(0,0,0,0.15); z-index: 1000; min-width: 200px;">
                        
                                <div v-for="usuario in likesPreviewUsers" 
                                    :key="usuario.ID" 
                                    style="margin-bottom: 6px; padding-bottom: 8px; border-bottom: 1px solid #f0f0f0;">
                                    
                                    <div style="display: flex; align-items: center; gap: 8px;">
                                        <img :src="usuario.FOTO_PERFIL ? repo + '/public/' + usuario.FOTO_PERFIL : './assets/images/perfil.svg'" 
                                        style="width: 30px; height: 30px; border-radius: 4px; object-fit: cover;">
                                    
                                        <div style="flex: 1; min-width: 0;">
                                            <div  class="usuario-nombre" style="font-size: 13px; font-family: var(--font-primary);">{{usuario.NOMBRE}}</div>
                                            <div  class="usuario-usuario" style="font-size: 11px; font-family: var(--font-primary);">@{{usuario.USUARIO}}</div>
                                        </div>
                                    </div>
                                </div>

                                <div v-if="likesUsers.length > 5" 
                                    style="font-family: var(--font-primary); font-size: 11px; color: #666; margin-top: 4px;">
                                    y {{likesUsers.length - 5}} persona{{(likesUsers.length - 5) > 1 ? 's' : ''}} más...
                                </div>
                                
                                <div style="position: absolute; top: -6px; left: 50%; transform: translateX(-50%); 
                                            width: 0; height: 0; border-left: 6px solid transparent; border-right: 6px solid transparent; 
                                            border-bottom: 6px solid white;">
                                </div>
                            </div> 
                            -->

                        </div>

                        <!-- MODAL COMPLETO DE USUARIOS QUE DIERON LIKE -->
                        <div v-if="showLikesModal" 
                            class="modal-overlay" 
                            style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; 
                                    background: rgba(0,0,0,0.5); z-index: 2000; display: flex; 
                                    align-items: center; justify-content: center;"
                            @click.self="cerrarModalLikes">
                            
                            <div class="modal-content" 
                                style="background: white; border-radius: 12px; padding: 20px; 
                                        max-width: 550px; width: 90%; max-height: 80vh; overflow-y: auto;">
                                
                                <!-- Encabezado del modal -->
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                                <h2 style="margin: 0; font-size: 20px; color: #333; font-family: var(--font-primary);">
                                    <span style="margin-right: 10px;">Todas</span>  
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 10 9">
                                            <path fill="#f1928d" 
                                                d="M7.29 0a2.738 2.738 0 0 0-1.33.366 2.616 2.616 0 0 0-.96.96 2.616 2.616 0 0 0-.96-.96A2.738 2.738 0 0 0 2.71 0 2.876 2.876 0 0 0 .75.878a2.678 2.678 0 0 0-.748 1.956c0 2.723 4.563 5.868 4.757 6.002L5 9l.24-.164c.195-.133 4.758-3.28 4.758-6.002A2.678 2.678 0 0 0 9.25.878 2.876 2.876 0 0 0 7.29 0Z" />
                                        </svg>
                                        {{likesUsers.length}}
                                    </h2>
                                    <button @click="cerrarModalLikes" 
                                            style="background: none; border: none; font-size: 24px; cursor: pointer; color: #666;">
                                        ×
                                    </button>
                                </div>
                                <div style="border-bottom: 2px solid #ddd; margin-bottom: 15px;"></div>

                                <!-- Lista completa de usuarios -->
                                <div v-if="likesUsers.length > 0" class="usuarios-likes-list">
                                    <div v-for="usuario in likesUsers" 
                                        :key="usuario.ID" 
                                        class="usuario-like-item"
                                        style="display: flex; align-items: center; gap: 12px; padding: 8px 0; 
                                                border-bottom: 1px solid #f0f0f0;">
                                        
                                        <!-- Foto de perfil -->
                                        <div class="usuario-foto">
                                            <img :src="usuario.FOTO_PERFIL ? repo + '/public/' + usuario.FOTO_PERFIL : './assets/images/perfil_cuadrado.svg'" 
                                                alt="Imagen del perfil del usuario" 
                                                style="width: 100%; border-radius: 4px; object-fit: cover;">
                                        </div>
                                        
                                        <!-- Información del usuario -->
                                        <div class="usuario-info" style="flex: 1; min-width: 0;">
                                            <a v-if="!usuario.BLOQUEADO" :href="`perfil?id=${usuario.ID}`" style="text-decoration: none; color: inherit;">
                                                <p class="usuario-nombre" style="margin-top: 2px; margin-bottom: 4px; font-size: 20px; font-family: var(--font-primary);">{{usuario.NOMBRE}}</p>
                                                <p class="usuario-usuario" style="margin-top: 4px; font-size: 12px; font-family: var(--font-primary);">@{{usuario.USUARIO}}</p>
                                            </a>
                                            <div v-else style="text-decoration: none; color: inherit;">
                                                <p class="usuario-nombre" style="margin-top: 2px; margin-bottom: 4px; font-size: 20px; font-family: var(--font-primary);">{{usuario.NOMBRE}}</p>
                                                <p class="usuario-usuario" style="margin-top: 4px; font-size: 12px; font-family: var(--font-primary);">@{{usuario.USUARIO}}</p>
                                            </div>
                                        </div>
                                        
                                        <!-- Botón de seguir/dejar de seguir -->
                                        <div class="usuario-actions" v-if="usuario.ID !== datosSesion.ID && !usuario.BLOQUEADO">
                                            <!-- Botón: Dejar de seguir -->
                                            <button v-if="usuario.esSeguido === true" 
                                                    @click="dejarDeSeguirUsuario(usuario.ID, usuario)"
                                                    style="background-color: #ea806e; color: white; border: none; 
                                                        border-radius: 20px; padding: 6px 12px; font-size: 12px; 
                                                        cursor: pointer; display: flex; align-items: center; gap: 4px;">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="white">
                                                    <rect x="4" y="10" width="16" height="4" />
                                                </svg>
                                                Dejar de seguir
                                            </button>
                                            
                                            <!-- Botón: Seguir -->
                                            <button v-else 
                                                    @click="seguirUsuario(usuario.ID, usuario)"
                                                    class="likes-full-user-follow-btn"
                                                    style="background-color: white; color: #ea806e; border: 1px solid #ea806e; 
                                                        border-radius: 20px; padding: 6px 12px; font-size: 12px; 
                                                        cursor: pointer; display: flex; align-items: center; gap: 4px;">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="#ea806e">
                                                    <rect x="10" y="4" width="4" height="16" />
                                                    <rect x="4" y="10" width="16" height="4" />
                                                </svg>
                                                Seguir
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Mensaje si no hay usuarios -->
                                <div v-else style="text-align: center; color: #666; padding: 20px;">
                                    Aún no hay usuarios que hayan dado like a este artículo.
                                </div>
                            </div>
                        </div>

                        <a class="iconos-responsive" id="coment" alt="Comment Icon" @click="toggleComentarios" style="cursor: pointer; display: flex; align-items: center; gap: 5px; text-decoration: none; color: inherit;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24"
                                    stroke="#ffffff" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-comment">
                                    <path fill="#B9B9B9" d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path>
                                </svg>
                                <span class="footer-text" style="cursor: pointer;" :style="articulo.comentarios > 0 ? 'text-decoration: underline !important;' : ''">
                                    {{articulo.comentarios}}
                                </span>
                            </a>
                        </div>
                    </div>
                    <div class="separator-icon">
                        <a v-if="this.isAuthor" class="iconos-responsive" :href="'<?php echo $ref_rel; ?>articulo?id='+this.articulo.id+'&edit=true'">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-edit pencil-icon">
                                <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"></path><path d="m15 5 4 4"></path>
                            </svg>
                        </a>
                        <a v-if="this.isAuthor && this.articulo.privacidad == 1 && !this.edit" class="icon iconos-responsive" @click.stop="abrirGestionInvitaciones()" title="Gestionar invitaciones">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" style="width:20px !important; height:20px !important;">
                                <path d="M7 14s-1 0-1-1 1-4 5-4 5 3 5 4-1 1-1 1H7zm4-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6z"/>
                                <path fill-rule="evenodd" d="M5.216 14A2.238 2.238 0 0 1 5 13c0-1.355.68-2.75 1.936-3.72A6.325 6.325 0 0 0 5 9c-4 0-5 3-5 4s1 1 1 1h4.216z"/>
                                <path d="M4.5 8a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5z"/>
                            </svg>
                        </a>
                        <a class="iconos-responsive" alt="Save Icon" @click.stop="saveComputed ? quitarGuardado() : guardarBlogui()"
                            :class="{'saved': saveComputed}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                fill="none" stroke="#ffffff" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-bookmark"
                                :class="{ 'saved': saveComputed }">
                                <path d="m19 21-7-4-7 4V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16z"></path>
                            </svg>
                        </a>
                        <a class="iconos-responsive" href="#" @click.stop="abrirModal">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                fill="none" stroke="#ffffff" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-upload share-icon">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17,8 12,3 7,8"></polyline><line x1="12" x2="12" y1="3" y2="15"></line>
                            </svg>
                        </a>
                        <?php if (!empty($_SESSION['login_blogui']) && $_SESSION['login_blogui'] == true): ?>
                        <div v-if="!isAuthor" class="articulo-dropdown-container">
                            <button class="articulo-dropdown-toggle" @click="toggleReportDropdown('top')" :aria-expanded="showReportDropdownTop" title="Opciones del artículo">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="none" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-morehorizontal">
                                    <circle cx="12" cy="12" r="1.8"></circle><circle cx="19" cy="12" r="1.8"></circle><circle cx="5" cy="12" r="1.8"></circle>
                                </svg>
                            </button>
                            
                            <!-- Menú dropdown -->
                            <div v-if="showReportDropdownTop" class="articulo-dropdown-menu">
                                <a @click.prevent="openReportModal(); closeAllDropdowns()" class="articulo-dropdown-item">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-flag menu-icon">
                                        <path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z"></path><line x1="4" x2="4" y1="22" y2="15"></line>
                                    </svg>
                                    Reportar artículo
                                </a>
                            </div>
                        </div>
                        <?php endif ?>
                    </div>
                </div>
            </div>

            <div class="contenido" hyphenate lang="es" id="contenidoArticulo" v-html="this.articulo.contenido" data-selectable>
            </div>

            <div class="tags" v-if="articulo.tags && articulo.tags.length">
                <span v-for="tag in articulo.tags" :key="tag" class="tag" @click="buscarPorTag(tag)" style="cursor: pointer;">
                    {{ tag.startsWith('#') ? tag : '#' + tag }}
                </span>
            </div>
            <!-- Barra de likes y comentarios con diseño idéntico al de arriba -->
            <div class="article__separator article_color">
                <div class="article__separator-icons">
                    <div class="separator-icon separator-icon-color">
                        <div class="footer-article">
                            <div class="social-icons">
                                <a href="#" alt="Reading Time">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                        stroke-linejoin="round" class="lucide lucide-time">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <polyline points="12 6 12 12 16 14"></polyline>
                                    </svg>
                                    <span class="footer-text">{{this.articulo.time === 0?1:this.articulo.time}}
                                        <span id="palabra-min" class="footer-text">min</span>
                                    </span>
                                </a>

                                <!-- Views with eye icon -->
                                <a href="#" alt="Views" class="views-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                        stroke-linejoin="round" class="lucide lucide-view">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>
                                    <span class="footer-text">{{this.articulo.vistas}}</span>
                                </a>
                            </div>
                        </div>
                        <!-- BOTÓN DE LIKES MODIFICADO -->
                        <div class="likes-container" style="position: relative; display: inline-block;z-index: 1;">
                            <!-- Botón de Like (mantiene funcionalidad original) -->
                            <a @click.prevent="toggleLike(articulo.id)" 
                                :class="['icon', 'like-icon', likedComputed ? 'liked' : '']" 
                                style="cursor: pointer; display: flex; align-items: center; gap: 5px; text-decoration: none; color: inherit;" 
                                alt="Like Icon">
                                
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24"
                                    stroke="#ffffff" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-heart">
                                    <path class="iconos-responsive" 
                                        :class="{ 'liked': likedComputed }" 
                                        d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                                </svg>
                                
                                <!-- Contador de likes con eventos de hover y click -->
                                <span class="likes-text" :style="likesComputed > 0 ? 'text-decoration: underline !important;' : ''"
                                    @click.stop="abrirModalLikes">
                                    {{likesComputed}}
                                </span>
                            </a>

                            <!-- Preview de likes comentada para que no se vea en el artículo                             
                            <div v-if="showLikesPreview && likesPreviewUsers.length > 0" 
                                class="likes-preview-tooltip"
                                style="position: absolute; top: 100%; left: 50%; transform: translateX(-50%) translateY(12px); 
                                        background: white; border: 1px solid #ddd; border-radius: 8px; padding: 12px; 
                                        box-shadow: 0 4px 12px rgba(0,0,0,0.15); z-index: 1000; min-width: 200px;">
                        
                                <div v-for="usuario in likesPreviewUsers" 
                                    :key="usuario.ID" 
                                    style="margin-bottom: 6px; padding-bottom: 8px; border-bottom: 1px solid #f0f0f0;">
                                    
                                    <div style="display: flex; align-items: center; gap: 8px;">
                                        <img :src="usuario.FOTO_PERFIL ? repo + '/public/' + usuario.FOTO_PERFIL : './assets/images/perfil.svg'" 
                                        style="width: 30px; height: 30px; border-radius: 4px; object-fit: cover;">
                                    
                                        <div style="flex: 1; min-width: 0;">
                                            <div  class="usuario-nombre" style="font-size: 13px; font-family: var(--font-primary);">{{usuario.NOMBRE}}</div>
                                            <div  class="usuario-usuario" style="font-size: 11px; font-family: var(--font-primary);">@{{usuario.USUARIO}}</div>
                                        </div>
                                    </div>
                                </div>

                                <div v-if="likesUsers.length > 5" 
                                    style="font-family: var(--font-primary); font-size: 11px; color: #666; margin-top: 4px;">
                                    y {{likesUsers.length - 5}} persona{{(likesUsers.length - 5) > 1 ? 's' : ''}} más...
                                </div>
                                
                                <div style="position: absolute; top: -6px; left: 50%; transform: translateX(-50%); 
                                            width: 0; height: 0; border-left: 6px solid transparent; border-right: 6px solid transparent; 
                                            border-bottom: 6px solid white;">
                                </div>
                            </div> 
                            -->

                        </div>

                        <!-- MODAL COMPLETO DE USUARIOS QUE DIERON LIKE -->
                        <div v-if="showLikesModal" 
                            class="modal-overlay" 
                            style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; 
                                    background: rgba(0,0,0,0.5); z-index: 2000; display: flex; 
                                    align-items: center; justify-content: center;"
                            @click.self="cerrarModalLikes">
                            
                            <div class="modal-content" 
                                style="background: white; border-radius: 12px; padding: 20px; 
                                        max-width: 550px; width: 90%; max-height: 80vh; overflow-y: auto;">
                                
                                <!-- Encabezado del modal -->
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                                <h2 style="margin: 0; font-size: 20px; color: #333; font-family: var(--font-primary);">
                                    <span style="margin-right: 10px;">Todas</span>  
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 10 9">
                                            <path fill="#f1928d" 
                                                d="M7.29 0a2.738 2.738 0 0 0-1.33.366 2.616 2.616 0 0 0-.96.96 2.616 2.616 0 0 0-.96-.96A2.738 2.738 0 0 0 2.71 0 2.876 2.876 0 0 0 .75.878a2.678 2.678 0 0 0-.748 1.956c0 2.723 4.563 5.868 4.757 6.002L5 9l.24-.164c.195-.133 4.758-3.28 4.758-6.002A2.678 2.678 0 0 0 9.25.878 2.876 2.876 0 0 0 7.29 0Z" />
                                        </svg>
                                        {{likesUsers.length}}
                                    </h2>
                                    <button @click="cerrarModalLikes" 
                                            style="background: none; border: none; font-size: 24px; cursor: pointer; color: #666;">
                                        ×
                                    </button>
                                </div>
                                <div style="border-bottom: 2px solid #ddd; margin-bottom: 15px;"></div>

                                <!-- Lista completa de usuarios -->
                                <div v-if="likesUsers.length > 0" class="usuarios-likes-list">
                                    <div v-for="usuario in likesUsers" 
                                        :key="usuario.ID" 
                                        class="usuario-like-item"
                                        style="display: flex; align-items: center; gap: 12px; padding: 8px 0; 
                                                border-bottom: 1px solid #f0f0f0;">
                                        
                                        <!-- Foto de perfil -->
                                        <div class="usuario-foto">
                                            <img :src="usuario.FOTO_PERFIL ? repo + '/public/' + usuario.FOTO_PERFIL : './assets/images/perfil_cuadrado.svg'" 
                                                alt="Imagen del perfil del usuario" 
                                                style="width: 100%; border-radius: 4px; object-fit: cover;">
                                        </div>
                                        
                                        <!-- Información del usuario -->
                                        <div class="usuario-info" style="flex: 1; min-width: 0;">
                                            <a v-if="!usuario.BLOQUEADO" :href="`perfil?id=${usuario.ID}`" style="text-decoration: none; color: inherit;">
                                                <p class="usuario-nombre" style="margin-top: 2px; margin-bottom: 4px; font-size: 20px; font-family: var(--font-primary);">{{usuario.NOMBRE}}</p>
                                                <p class="usuario-usuario" style="margin-top: 4px; font-size: 12px; font-family: var(--font-primary);">@{{usuario.USUARIO}}</p>
                                            </a>
                                            <div v-else style="text-decoration: none; color: inherit;">
                                                <p class="usuario-nombre" style="margin-top: 2px; margin-bottom: 4px; font-size: 20px; font-family: var(--font-primary);">{{usuario.NOMBRE}}</p>
                                                <p class="usuario-usuario" style="margin-top: 4px; font-size: 12px; font-family: var(--font-primary);">@{{usuario.USUARIO}}</p>
                                            </div>
                                        </div>
                                        
                                        <!-- Botón de seguir/dejar de seguir -->
                                        <div class="usuario-actions" v-if="usuario.ID !== datosSesion.ID && !usuario.BLOQUEADO">
                                            <!-- Botón: Dejar de seguir -->
                                            <button v-if="usuario.esSeguido === true" 
                                                    @click="dejarDeSeguirUsuario(usuario.ID, usuario)"
                                                    style="background-color: #ea806e; color: white; border: none; 
                                                        border-radius: 20px; padding: 6px 12px; font-size: 12px; 
                                                        cursor: pointer; display: flex; align-items: center; gap: 4px;">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="white">
                                                    <rect x="4" y="10" width="16" height="4" />
                                                </svg>
                                                Dejar de seguir
                                            </button>
                                            
                                            <!-- Botón: Seguir -->
                                            <button v-else 
                                                    @click="seguirUsuario(usuario.ID, usuario)"
                                                    class="likes-full-user-follow-btn"
                                                    style="background-color: white; color: #ea806e; border: 1px solid #ea806e; 
                                                        border-radius: 20px; padding: 6px 12px; font-size: 12px; 
                                                        cursor: pointer; display: flex; align-items: center; gap: 4px;">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 24 24" fill="#ea806e">
                                                    <rect x="10" y="4" width="4" height="16" />
                                                    <rect x="4" y="10" width="16" height="4" />
                                                </svg>
                                                Seguir
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Mensaje si no hay usuarios -->
                                <div v-else style="text-align: center; color: #666; padding: 20px;">
                                    Aún no hay usuarios que hayan dado like a este artículo.
                                </div>
                            </div>
                        </div>

                        <a class="iconos-responsive" id="coment" alt="Comment Icon" @click="toggleComentarios" style="cursor: pointer; display: flex; align-items: center; gap: 5px; text-decoration: none; color: inherit;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24"
                                    stroke="#ffffff" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-comment">
                                    <path fill="#B9B9B9" d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path>
                                </svg>
                                <span class="footer-text" style="cursor: pointer;" :style="articulo.comentarios > 0 ? 'text-decoration: underline !important;' : ''">
                                    {{articulo.comentarios}}
                                </span>
                            </a>
                    </div>
                    <div class="separator-icon">
                        <a v-if="this.isAuthor" class="iconos-responsive" :href="'<?php echo $ref_rel; ?>articulo?id='+this.articulo.id+'&edit=true'">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-edit pencil-icon">
                                <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"></path><path d="m15 5 4 4"></path>
                            </svg>
                        </a>
                        <a v-if="this.isAuthor && this.articulo.privacidad == 1 && !this.edit" class="icon iconos-responsive" @click.stop="abrirGestionInvitaciones()" title="Gestionar invitaciones">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M7 14s-1 0-1-1 1-4 5-4 5 3 5 4-1 1-1 1H7zm4-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6z"/>
                                <path fill-rule="evenodd" d="M5.216 14A2.238 2.238 0 0 1 5 13c0-1.355.68-2.75 1.936-3.72A6.325 6.325 0 0 0 5 9c-4 0-5 3-5 4s1 1 1 1h4.216z"/>
                                <path d="M4.5 8a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5z"/>
                            </svg>
                        </a>
                        <a class="iconos-responsive" alt="Save Icon" @click.stop="saveComputed ? quitarGuardado() : guardarBlogui()" 
                            :class="{'saved': saveComputed}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                fill="none" stroke="#ffffff" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-bookmark"
                                :class="{ 'saved': saveComputed }">
                                <path d="m19 21-7-4-7 4V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16z"></path>
                            </svg>
                        </a>
                        <a class="iconos-responsive" href="#" @click.stop="abrirModal">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                fill="none" stroke="#ffffff" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" class="lucide lucide-upload share-icon">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17,8 12,3 7,8"></polyline><line x1="12" x2="12" y1="3" y2="15"></line>
                            </svg>
                        </a>
                        <?php if (!empty($_SESSION['login_blogui']) && $_SESSION['login_blogui'] == true): ?>
                        <div v-if="!isAuthor" class="articulo-dropdown-container">
                            <button class="articulo-dropdown-toggle" @click="toggleReportDropdown('bottom')" :aria-expanded="showReportDropdownBottom" title="Opciones del artículo">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="none" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-morehorizontal">
                                    <circle cx="12" cy="12" r="1.8"></circle><circle cx="19" cy="12" r="1.8"></circle><circle cx="5" cy="12" r="1.8"></circle>
                                </svg>
                            </button>
                            
                            <!-- Menú dropdown -->
                            <div v-if="showReportDropdownBottom" class="articulo-dropdown-menu">
                                <a @click.prevent="openReportModal(); closeAllDropdowns()" class="articulo-dropdown-item">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-flag menu-icon">
                                        <path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z"></path><line x1="4" x2="4" y1="22" y2="15"></line>
                                    </svg>
                                    Reportar artículo
                                </a>
                            </div>
                        </div>
                        <?php endif ?>
                    </div>
                </div>
            </div>
            
            <!-- Línea blanca inmediatamente después de la barra -->
            <div style="width: 100%; height: 1px; background: #59595980; margin: 0;">
            </div>
            
        </section>
        
        <!-- Sección de comentarios a todo el ancho antes del botón -->
        <section id="section-comentarios-art" v-if="this.articulo.id && this.author && this.showComent" style="margin-top: 0px;">
            <h4 class="font-tinos text-center">Comentarios</h4>
            <div class="comentarios-container">
                <blogui-comment ref="comentarios" class="blogui-comentario blogui-scroll"
                :ref_rel="'<?php echo $ref_rel; ?>' "
                :blogui="articulo.id" :usuario="author.id" :show-header="true"
                :usuario_sesion="this.datosSesion"/>
            </div>
            <div style="margin-bottom: 35px;margin-top:15px;width: 100%; height: 1px; background: white;"></div>
        </section>
        
        <!-- Margen grande para el botón -->
        <div style="margin-bottom: 45px; width: 100%; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 10px;">
            <div v-if="yaEstasAlDia" class="badge-ya-estas-al-dia" style="display: inline-flex; align-items: center; padding: 10px 16px; border-radius: 24px; font-size: 14px; font-weight: 500;">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="rgb(241, 146, 141)" style="margin-right: 8px; flex-shrink: 0; width: 16px; height: 16px;">
                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                </svg>
                Ya estás al día
            </div>
            <button @click="iniciarTimerNavegacion()" 
                    class="btn-siguiente-blogui" 
                    style="background: linear-gradient(135deg, rgb(241, 146, 141), rgb(230, 120, 122)); color: white; border: none; padding: 15px 30px; border-radius: 25px; font-size: 16px; font-weight: 600; cursor: pointer; box-shadow: rgba(241, 146, 141, 0.3) 0px 4px 15px; transition: 0.3s; display: flex; align-items: center; gap: 10px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M8 0a8 8 0 1 1 0 16A8 8 0 0 1 8 0zM4.5 7.5a.5.5 0 0 0 0 1h5.793l-2.147 2.146a.5.5 0 0 0 .708.708l3-3a.5.5 0 0 0 0-.708l-3-3a.5.5 0 1 0-.708.708L10.293 7.5H4.5z"></path>
                </svg>
                Leer siguiente Blogui
            </button>
        </div>
<div id="modal-compartir" class="modal" v-show="mostrarModalGlobal" :class="{'mostrar': mostrarModalGlobal}">
    <div class="modal-contenido">
        <h2>Compartir en Redes Sociales</h2>
        
        <div v-if="articulo.privacidad == 2 && isAuthor" style="background-color: #fff3cd; border: 1px solid #ffc107; border-radius: 8px; padding: 12px; margin-bottom: 15px; text-align: left;">
            <p style="margin: 0; font-size: 14px; color: #856404;">
                <strong>⚠️ Artículo Oculto:</strong> Este es un enlace especial con acceso directo. Cualquier persona con este enlace podrá ver el artículo, incluso si no está registrada.
            </p>
        </div>
        
        <input type="text" id="input-link" readonly>
        <button class="copy-btn" @click="copiarDesdeModal">Copiar Enlace</button>
    </div>

    <div class="redes-sociales">
        <button @click="compartirRed('whatsapp')" class="btn-red" id="btn-whatsapp">
            <img src="./assets/images/icono-whatsapp.png" alt="WhatsApp">
        </button>
        <button @click="compartirRed('facebook')" class="btn-red" id="btn-facebook">
            <img src="./assets/images/icono-facebook2.png" alt="Facebook">
        </button>
        <button @click="compartirRed('instaStories')" class="btn-red" id="btn-instastories">
            <img src="./assets/images/icono-instagram.png" alt="InstaStories">
        </button>
        <button @click="compartirRed('twitter')" class="btn-red" id="btn-twitter">
            <img src="./assets/images/icono-twitterx.png" alt="X (Twitter)">
        </button>
        <button @click="compartirRed('telegram')" class="btn-red" id="btn-telegram">
            <img src="./assets/images/icono-telegram.png" alt="Telegram">
        </button>
        
        <button @click="abrirModalGruposLectura" class="btn-red" id="btn-grupos-lectura" title="Compartir en grupos de lectura">
            <svg
                xmlns="http://www.w3.org/2000/svg"
                width="20"
                height="20"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.5"
                stroke-linecap="round"
                stroke-linejoin="round"
                aria-hidden="true"
            >
                <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
            </svg>
        </button>
    </div>
    <button class="close-btn" @click="cerrarModal">&times;</button>
</div>

<div id="modal-compartir-grupos" class="modal" v-show="mostrarModalGruposLectura" :class="{'mostrar': mostrarModalGruposLectura}">
    <div class="modal-contenido" style="justify-content: space-between; width: 100%;">
        
        <button
            type="button"
            class="copy-btn"
            @click="volverDesdeGruposLectura"
            aria-label="Regresar"
        >
            <svg
                xmlns="http://www.w3.org/2000/svg"
                width="16"
                height="16"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.5"
                stroke-linecap="round"
                stroke-linejoin="round"
                aria-hidden="true"
            >
                <polyline points="15,18 9,12 15,6"></polyline>
            </svg>
        </button>
        <h2 style="margin-bottom: 0; text-align: center;">Compartir en grupos de lectura</h2>
    </div>
    
    <div class="modal-contenido" style="width: 100%;">
        <input
            type="text"
            id="input-link-grupos"
            v-model="buscarGruposLectura"
            placeholder="Buscar grupos..."
        >
    </div>

    <div class="modal-contenido" style="width: 100%; flex-direction: column; align-items: stretch;">
        <p v-if="gruposLecturaLoading">Cargando tus grupos...</p>
        <p v-else-if="!gruposLecturaLoading && gruposLectura.length === 0">Aún no perteneces a ningún grupo de lectura.</p>
        <p v-else-if="gruposLecturaFiltrados.length === 0">No se encontraron grupos.</p>
        
        <div v-else style="width: 100%;">
        <div
            v-for="grupo in gruposParaCompartirFiltrados" 
            :key="grupo.id_grupo"
            class="modal-contenido"
            style="width: 100%; justify-content: space-between; align-items: center; flex-wrap: nowrap;"
        >
            <div style="display: flex; align-items: center; gap: 10px; min-width: 0;">
            <div class="btn-red" style="width: 40px; height: 40px; overflow: hidden; border-radius: 8px;">
            <img
                v-if="resolveGroupBannerUrl(grupo.banner_url)"
                :src="resolveGroupBannerUrl(grupo.banner_url)"
                :alt="grupo.nombre_grupo"
                style="width: 40px; height: 40px; object-fit: cover;"
            >
        </div>
        <div style="display: flex; flex-direction: column; gap: 6px; min-width: 0;">
            <span style="font-weight: 600; font-size: 14px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                {{ grupo.nombre_grupo }}
            </span>
            <span v-if="grupo.privacidad" class="grupos-lectura__badge-privacy" :class="{'grupos-lectura__badge-privacy--private': grupo.privacidad === 'privado'}" style="display: inline-block; width: fit-content;">
                {{ grupo.privacidad === 'privado' ? 'Privado' : 'Público' }}
            </span>
        </div>
    </div>
    <button
        type="button"
        class="copy-btn"
        style="flex-shrink: 0;"
        @click="compartirEnGrupo(grupo)"
        :disabled="cargandoMasArticulos"
    >
        Publicar
    </button>
</div>

<div v-if="gruposParaCompartirFiltrados.length === 0" style="text-align: center; padding: 20px; color: #888;">
    <p>No tienes grupos donde tengas permisos para publicar.</p>
    <small>(Necesitas ser Escritor o Administrador)</small>
</div>
        </div>
    </div>
    <button class="close-btn" @click="cerrarModalGruposLectura">&times;</button>
</div>
        <!-- <blogui-comment class="blogui-comentario blogui-scroll fadeRightIn"
            v-if="this.articulo.id && this.author && this.showComent"
            :ref_rel="'<?php echo $ref_rel; ?>' "
            :blogui="articulo.id" :usuario="author.id" :show-header="true" /> -->
        
    <?php endif ?>

    <!-- MODAL DE REPORTAR ARTICULO -->
    <div v-if="showReportModal" class="report-overlay" @click="closeReportModal" style="position:fixed; inset:0; background:rgba(0,0,0,.5); backdrop-filter:blur(2px); z-index:1000; display:flex; align-items:center; justify-content:center;">
      <div @click.stop class="articulo-report-modal" style="position:relative; width:min(520px,92vw); padding:24px;
                    border-radius:16px; background:#1f1f1f; color:#e5e5e5;
                    border:1px solid rgba(245, 125, 118, 0.3); box-shadow:0 20px 60px rgba(0,0,0,.55);">
        
        <button @click="closeReportModal" class="articulo-report-close"
                style="position:absolute; right:12px; top:8px; width:36px; height:36px; border:none;
                       border-radius:999px; background:transparent; color:#bdbdbd; font-size:22px; cursor:pointer;">
          ×
        </button>

        <h3>Reportar artículo</h3>
        <p>¿Qué está pasando?</p>
        <p style="font-size:12.5px; opacity:.75; margin:8px 0 16px;">
          Checaremos las normas de la comunidad, así que no te preocupes de escoger la opción perfecta.
        </p>

    <form @submit.prevent="submitReport">
        <!-- Mostrar opciones de reporte -->
        <div v-if="showReportOptions">
            <fieldset style="border:0; padding:0; margin:0 0 18px; display:grid; gap:10px;">
                
                <div v-for="opt in reportOptions" :key="opt.value"
                     class="articulo-report-option"
                     @click="selectedReportReason = opt.value; onReasonChange()"
                     style="display:flex; align-items:center; gap:10px; padding:10px 12px; border-radius:10px; background:#232323; border:1px solid rgba(255,255,255,.06); cursor:pointer; width:100%;">
                    
                    <input
                        class="report-radio"
                        type="radio"
                        :id="`reason-articulo-${opt.value}`"
                        name="reason-articulo"
                        :value="opt.value"
                        v-model="selectedReportReason"
                        style="flex:0 0 auto; pointer-events: none;" />
                    <label
                        :for="`reason-articulo-${opt.value}`"
                        style="cursor:pointer; user-select:none; flex-grow: 1;">
                        {{ opt.label }}
                    </label>
                </div>
            </fieldset>
        </div>

        <!-- Mostrar opción seleccionada con botón volver -->
        <div v-else>
            <div style="margin-bottom: 18px;">
                <button type="button" @click="volverAOpciones" 
                        style="display:flex; align-items:center; gap:8px; padding:8px 12px; border-radius:8px; background:transparent; color:#bdbdbd; border:1px solid rgba(255,255,255,.1); cursor:pointer; margin-bottom:16px;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-back">
                        <path d="m12 19-7-7 7-7"></path><path d="M19 12H5"></path>
                    </svg>
                    Volver
                </button>
                
                <div style="padding:12px; border-radius:10px; background:#232323; border:1px solid rgba(255,255,255,.06);">
                    <div style="display:flex; align-items:center; gap:10px;">
                        <input type="radio" checked disabled style="flex:0 0 auto;" />
                        <label style="font-weight:500;">{{ selectedReportLabel }}</label>
                    </div>
                </div>
            </div>

            <!-- Mostrar textarea solo si se seleccionó "Otro" -->
            <div v-if="selectedReportReason === 'other'" style="margin-bottom:18px; width:100%;">
                <label for="reportDetails" style="display:block; margin-bottom:6px; font-size:14px;">
                    Detalles (obligatorio)
                </label>
                <textarea id="reportDetails" class="articulo-report-textarea"
                          v-model="reportDetails"
                          :maxlength="500"
                          placeholder="Describe por qué este artículo infringe las normas (máx. 500 caracteres)"
                          style="width:100%; min-height:80px; padding:10px; border-radius:10px; background:#232323; color:#e5e5e5; border:1px solid rgba(255,255,255,.1); resize:vertical; box-sizing:border-box;"></textarea>
                <p v-if="reportDetails.trim().length > 0 && reportDetails.trim().length < 10"
                   style="font-size:12px; color:#f1928d; margin-top:6px;">
                    Mínimo 10 caracteres requeridos.
                </p>
            </div>
        </div>

    <div v-if="!showReportOptions" class="articulo-report-buttons" style="display:flex; justify-content:center; gap:8px; width:100%;">
        <button type="button" @click="closeReportModal" class="articulo-report-cancel-btn"
                style="padding:10px 14px; border-radius:10px; background:transparent; color:#eaeaea;
                       border:1px solid rgba(255,255,255,.14); cursor:pointer; flex-grow:1;">
          Cancelar
        </button>
        <button type="submit" class="articulo-report-submit-btn"
                :disabled="!selectedReportReason || (selectedReportReason === 'other' && reportDetails.trim().length < 10) || isSubmittingReport"
                :style="{
                    padding: '10px 14px',
                    borderRadius: '10px',
                    background: '#f1928d', 
                    color: '#ffffff',
                    border: '1px solid transparent',
                    cursor: 'pointer',
                    flexGrow: '1', 
                    opacity: (!selectedReportReason || (selectedReportReason === 'other' && reportDetails.trim().length < 10) || isSubmittingReport) ? 0.5 : 1
                }">
          Denunciar
        </button>
    </div>
        </form>
      </div>
      </div>
    </div>

    <!-- Modal de Gestión de Invitaciones -->
    <div v-if="showModalInvitaciones" @click.self="cerrarModalInvitaciones()" style="position: fixed; inset: 0; background: rgba(0, 0, 0, 0.5); display: flex; justify-content: center; align-items: center; z-index: 9999; padding: 20px;">
        <div @click.stop :style="{background: isDarkMode ? '#1a1a1a' : 'white', borderRadius: '12px', maxWidth: '600px', width: '100%', maxHeight: '80vh', overflowY: 'auto', boxShadow: '0 10px 40px rgba(0,0,0,0.3)'}">
            <!-- Header -->
            <div :style="{padding: '1.5rem', borderBottom: isDarkMode ? '1px solid #333' : '1px solid #e5e5e5', display: 'flex', justifyContent: 'space-between', alignItems: 'center', position: 'sticky', top: 0, background: isDarkMode ? '#1a1a1a' : 'white', zIndex: 1}">
                <h3 :style="{margin: 0, fontSize: '1.25rem', fontWeight: 600, color: isDarkMode ? '#e5e5e5' : '#333'}">Gestionar invitaciones</h3>
                <button @click="cerrarModalInvitaciones()" :style="{background: 'none', border: 'none', fontSize: '1.5rem', cursor: 'pointer', color: isDarkMode ? '#aaa' : '#666', padding: 0, width: '30px', height: '30px', display: 'flex', alignItems: 'center', justifyContent: 'center', borderRadius: '4px', transition: 'background 0.2s'}" @mouseover="$event.target.style.backgroundColor=isDarkMode ? '#333' : '#f0f0f0'" @mouseout="$event.target.style.backgroundColor='transparent'">
                    ×
                </button>
            </div>
            
            <!-- Body -->
            <div style="padding: 1.5rem;">
                <!-- Búsqueda de usuarios -->
                <div style="margin-bottom: 1.5rem;">
                    <label :style="{display: 'block', fontWeight: 600, marginBottom: '0.5rem', fontSize: '14px', color: isDarkMode ? '#e5e5e5' : '#333'}">Buscar usuarios para invitar</label>
                    <div style="position: relative;">
                        <input 
                            v-model="busquedaUsuariosModal" 
                            @input="buscarUsuariosModal" 
                            type="text" 
                            placeholder="Escribe un nombre o usuario..." 
                            :style="{width: '100%', padding: '0.75rem', border: isDarkMode ? '1px solid #444' : '1px solid #ddd', borderRadius: '8px', fontSize: '14px', boxSizing: 'border-box', background: isDarkMode ? '#2a2a2a' : 'white', color: isDarkMode ? '#e5e5e5' : '#333'}">
                        <div v-if="usuariosEncontradosModal.length > 0" :style="{position: 'absolute', width: '100%', background: isDarkMode ? '#2a2a2a' : 'white', border: isDarkMode ? '1px solid #444' : '1px solid #ddd', borderRadius: '8px', marginTop: '4px', maxHeight: '250px', overflowY: 'auto', zIndex: 1000, boxShadow: '0 4px 12px rgba(0,0,0,0.15)'}">
                            <div 
                                v-for="usuario in usuariosEncontradosModal" 
                                :key="usuario.ID"
                                @click="invitarUsuarioModal(usuario)"
                                :style="{padding: '0.75rem', cursor: 'pointer', display: 'flex', alignItems: 'center', gap: '0.75rem', borderBottom: isDarkMode ? '1px solid #333' : '1px solid #f0f0f0', transition: 'background 0.2s', background: isDarkMode ? '#2a2a2a' : 'white'}"
                                @mouseover="$event.currentTarget.style.backgroundColor=isDarkMode ? '#333' : '#f8f8f8'"
                                @mouseout="$event.currentTarget.style.backgroundColor=isDarkMode ? '#2a2a2a' : 'white'">
                                <img :src="usuario.FOTO_PERFIL ? repo + '/public/' + usuario.FOTO_PERFIL : './assets/images/perfil.svg'" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover; background-size: cover; background-position: center center;">
                                <div style="flex: 1;">
                                    <div :style="{fontWeight: 600, fontSize: '14px', color: isDarkMode ? '#e5e5e5' : '#333'}">{{ usuario.NOMBRE }}</div>
                                    <div :style="{fontSize: '12px', color: isDarkMode ? '#aaa' : '#888'}">@{{ usuario.USUARIO }}</div>
                                </div>
                                <span style="font-size: 13px; color: #F1928D; font-weight: 600;">Invitar →</span>
                            </div>
                        </div>
                        <div v-if="buscandoUsuariosModal" :style="{textAlign: 'center', padding: '1rem', color: isDarkMode ? '#aaa' : '#666', fontSize: '13px'}">
                            <span style="display: inline-block; animation: spin 1s linear infinite;">⏳</span> Buscando...
                        </div>
                    </div>
                </div>

                <!-- Separador -->
                <div :style="{borderTop: isDarkMode ? '2px solid #333' : '2px solid #f0f0f0', margin: '1.5rem 0'}"></div>

                <!-- Lista de invitados -->
                <div>
                    <h4 :style="{margin: '0 0 1rem 0', fontSize: '1rem', fontWeight: 600, color: isDarkMode ? '#e5e5e5' : '#333'}">Usuarios invitados ({{ usuariosInvitadosModal.length }})</h4>
                    
                    <div v-if="cargandoInvitadosModal" :style="{textAlign: 'center', padding: '2rem', color: isDarkMode ? '#aaa' : '#888'}">
                        <span style="display: inline-block; animation: spin 1s linear infinite; font-size: 24px;">⏳</span>
                        <p style="margin-top: 0.5rem; font-size: 14px;">Cargando invitaciones...</p>
                    </div>
                    
                    <div v-else-if="usuariosInvitadosModal.length === 0" :style="{textAlign: 'center', padding: '3rem 1rem', background: isDarkMode ? '#2a2a2a' : '#f9f9f9', borderRadius: '8px', color: isDarkMode ? '#aaa' : '#666'}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" :fill="isDarkMode ? '#aaa' : 'currentColor'" viewBox="0 0 16 16" style="opacity: 0.3; margin-bottom: 1rem;">
                            <path d="M7 14s-1 0-1-1 1-4 5-4 5 3 5 4-1 1-1 1H7zm4-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6z"/>
                            <path fill-rule="evenodd" d="M5.216 14A2.238 2.238 0 0 1 5 13c0-1.355.68-2.75 1.936-3.72A6.325 6.325 0 0 0 5 9c-4 0-5 3-5 4s1 1 1 1h4.216z"/>
                            <path d="M4.5 8a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5z"/>
                        </svg>
                        <p style="font-size: 14px; margin: 0;">No hay invitaciones aún</p>
                        <p style="font-size: 12px; margin-top: 0.25rem; opacity: 0.7;">Busca usuarios arriba para invitarlos</p>
                    </div>
                    
                    <div v-else style="max-height: 350px; overflow-y: auto;">
                        <div 
                            v-for="invitado in usuariosInvitadosModal" 
                            :key="invitado.ID"
                            :style="{padding: '1rem', display: 'flex', alignItems: 'center', gap: '0.75rem', border: isDarkMode ? '1px solid #333' : '1px solid #e5e5e5', borderRadius: '8px', marginBottom: '0.75rem', transition: 'all 0.2s', background: isDarkMode ? '#1a1a1a' : 'white'}"
                            @mouseover="$event.currentTarget.style.borderColor='#F1928D'; $event.currentTarget.style.backgroundColor=isDarkMode ? '#2a2a2a' : '#fff5f5'"
                            @mouseout="$event.currentTarget.style.borderColor=isDarkMode ? '#333' : '#e5e5e5'; $event.currentTarget.style.backgroundColor=isDarkMode ? '#1a1a1a' : 'white'">
                            <img :src="invitado.FOTO_PERFIL ? repo + '/public/' + invitado.FOTO_PERFIL : './assets/images/perfil.svg'" :style="{width: '45px', height: '45px', borderRadius: '50%', objectFit: 'cover', backgroundSize: 'cover', backgroundPosition: 'center center', border: isDarkMode ? '2px solid #333' : '2px solid #f0f0f0'}">
                            <div style="flex: 1;">
                                <div :style="{fontWeight: 600, fontSize: '14px', color: isDarkMode ? '#e5e5e5' : '#333', marginBottom: '2px'}">{{ invitado.NOMBRE }}</div>
                                <div :style="{fontSize: '12px', color: isDarkMode ? '#aaa' : '#888', marginBottom: '4px'}">@{{ invitado.USUARIO }}</div>
                                <div style="display: flex; align-items: center; gap: 0.5rem; font-size: 11px;">
                                    <span v-if="invitado.ESTADO == 1" style="display: inline-flex; align-items: center; gap: 0.25rem; color: #ffffff; background: #f1928d; padding: 2px 8px; border-radius: 12px; font-weight: 600;">
                                        <span style="font-size: 10px;">✓</span> Aceptada
                                    </span>
                                    <span v-else style="display: inline-flex; align-items: center; gap: 0.25rem; color: #f1928d; background: #fef2f1; padding: 2px 8px; border-radius: 12px; font-weight: 600;">
                                        <span style="font-size: 10px;">⏳</span> Pendiente
                                    </span>
                                    <span :style="{color: isDarkMode ? '#666' : '#aaa'}">•</span>
                                    <span :style="{color: isDarkMode ? '#aaa' : '#888'}">{{ formatearFecha(invitado.FECHA_CREACION) }}</span>
                                </div>
                            </div>
                            <button 
                                @click="cancelarInvitacionModal(invitado)"
                                :style="{padding: '0.5rem 1rem', background: isDarkMode ? '#1a1a1a' : 'white', border: '1.5px solid #f1928d', color: '#f1928d', borderRadius: '6px', fontSize: '12px', fontWeight: 600, cursor: 'pointer', transition: 'all 0.2s', whiteSpace: 'nowrap'}"
                                @mouseover="$event.target.style.backgroundColor='#f1928d'; $event.target.style.color='white'"
                                @mouseout="$event.target.style.backgroundColor=isDarkMode ? '#1a1a1a' : 'white'; $event.target.style.color='#f1928d'">
                                Cancelar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de Fallback -->
    <div v-if="showFallbackModal" class="fallback-modal-overlay" @click.self="cerrarModalFallback">
        <div class="fallback-modal-content">
            <div class="fallback-modal-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 2L2 7l10 5 10-5-10-5z"></path>
                    <path d="M2 17l10 5 10-5"></path>
                    <path d="M2 12l10 5 10-5"></path>
                </svg>
            </div>
            <h2 class="fallback-modal-title">
                <span class="fallback-modal-title-line1">Has llegado al final</span>
                <span class="fallback-modal-title-line2">de tu recorrido</span>
            </h2>
            <p class="fallback-modal-description">
                Ahora te mostraremos nuevas historias,<br>
                cuidadosamente seleccionadas para ti.
            </p>
            <div class="fallback-modal-actions">
                <button @click="continuarExplorando" class="fallback-modal-btn-primary">
                    Seguir explorando
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12 5 19 12 12 19"></polyline>
                    </svg>
                </button>
                <a @click="volverAlInicio" class="fallback-modal-link">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                    Volver al inicio
                </a>
            </div>
        </div>
    </div>

</main>
<?php require_once $ref_rel . "comments.php" ?>

<div v-if="toolbar.show" class="toolbar-content" style='
                display: none;
                position: absolute;
                top: 110px;
                left: 10px;
                /* inset: auto auto 0px 0px; */
                z-index: 1;
            '>
    <ul class='toolbar__menu'>
        <li class="toolbar__menu-item" style="display: none;">
            <a class="icon" id="comentar">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                    fill="none" stroke="white" stroke-width="1.5" stroke-linecap="round"
                    stroke-linejoin="round" class="lucide lucide-comment">
                    <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path>
                </svg>
            </a>
        </li>
        <li class="toolbar__menu-item" id="guardar">
            <a alt="Save Icon" @click.stop="articulo.isSave ? quitarGuardado(articulo) : guardarBlogui(articulo)" title="Marcar">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                    fill="none" stroke="white" stroke-width="1.5" stroke-linecap="round"
                    stroke-linejoin="round" class="lucide lucide-bookmark"
                    :fill="articulo.isSave ? '#f1928d' : '#B9B9B9'">
                    <path d="m19 21-7-4-7 4V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16z"></path>
                </svg>
            </a>
        </li>
        <li class="toolbar__menu-item" id="marcar">
            <a class="icon" title="Subrayar">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                    fill="none" stroke="white" stroke-width="1.5" stroke-linecap="round"
                    stroke-linejoin="round" class="lucide lucide-highlight">
                    <path d="m9 11-6 6v3h9l3-3"></path><path d="m22 12-4.6 4.6a2 2 0 0 1-2.8 0l-5.2-5.2a2 2 0 0 1 0-2.8L14 4"></path>
                </svg>
            </a>
        </li>
        <li class="toolbar__menu-item">
            <a class="icon" id="eliminar" title="Eliminar Subrayado">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                    fill="none" stroke="white" stroke-width="1.5" stroke-linecap="round"
                    stroke-linejoin="round" class="lucide lucide-trash">
                    <path d="M3 6h18"></path><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"></path><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"></path><line x1="10" x2="10" y1="11" y2="17"></line><line x1="14" x2="14" y1="11" y2="17"></line>
                </svg>
            </a>
        </li>
        <li class="toolbar__menu-item">
            <a class="icon" id="eliminar_marcador" title="Eliminar Marcador">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                    fill="none" stroke="white" stroke-width="1.5" stroke-linecap="round"
                    stroke-linejoin="round" class="lucide lucide-bookmark">
                    <!-- icono de bookmark -->
                    <path d="m19 21-7-4-7 4V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16z"></path>
                    <!-- X de no bookmark -->
                    <path d="M7 7l6 6m0-6l-6 6" stroke="#e74c3c" stroke-width="2" stroke-linecap="round" />
                </svg>
            </a>
        </li>
    </ul>
</div>
<!-- Para usar iconos -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">