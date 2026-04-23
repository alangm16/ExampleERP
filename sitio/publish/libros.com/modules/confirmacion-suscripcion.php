<div id="suscripcion_exitosa" class="min-h-screen bg-gradient-to-br from-background via-muted/30 to-secondary/20"> 
  
  
    <div class="relative container mx-auto px-4 py-12">
      <div class="max-w-2xl mx-auto text-center space-y-8">
        
        <!-- Icono de exito -->
        <div class="flex justify-center mb-8">
          <div class="success-icon-container">
            <div class="w-20 h-20 bg-success rounded-full flex items-center justify-center animate:suscripcion-exitosa-icon">
              <svg 
                class="w-10 h-10 text-success-foreground" 
                fill="none" 
                stroke="currentColor" 
                viewBox="0 0 24 24"
              >
                <path 
                  stroke-linecap="round" 
                  stroke-linejoin="round" 
                  stroke-width="3" 
                  d="M5 13l4 4L19 7"
                ></path>
    
              >
          
              </svg>
            </div>
          </div>
        </div>

        <!-- Titulo-->
        <div class="space-y-4 animate-fade-in-up">
          <h1 class="text-4xl md:text-5xl font-bold text-text-dark leading-tight">
            ¡Suscripción realizada con éxito a
            <span class="text-accent">Libros que te llegan</span>!
          </h1>
          
          <div class="flex items-center justify-center gap-2 text-lg text-muted-foreground">
            <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
            </svg>
            <span>Tu aventura literaria comienza ahora</span>
          </div>
        </div>

        <!-- Confirmación de Email -->
                <!-- Confirmación de Email -->
                <div v-if="!isLoading && !error" class="p-6 bg-card/80 backdrop-blur-sm animate-fade-in-up border-success/20 rounded-lg border">
          <div class="flex items-center gap-3 justify-center text-center">
            <svg class="w-5 h-5 text-success flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 7.89a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
            </svg>
            <p class="text-text-dark">
              Hemos enviado un correo a
              <span class="font-semibold text-primary">
                {{ subscriptionData.email }}
              </span>
              con los detalles de tu suscripción.
            </p>
          </div>
        </div>

        <!-- Loading State -->
        <div v-if="isLoading" class="p-6 bg-card/80 backdrop-blur-sm animate-fade-in-up border-success/20 rounded-lg border">
          <div class="flex items-center gap-3 justify-center text-center">
            <div class="animate-spin rounded-full h-5 w-5 border-b-2 border-primary"></div>
            <p class="text-text-dark">Cargando datos de tu suscripción...</p>
          </div>
        </div>

        <!-- Error State -->
        <div v-if="error" class="p-6 bg-red-50 backdrop-blur-sm animate-fade-in-up border-red-200 rounded-lg border">
          <div class="flex items-center gap-3 justify-center text-center">
            <svg class="w-5 h-5 text-red-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <p class="text-red-700">{{ error }}</p>
          </div>
        </div>

        <!-- Detalles de suscripción -->
        <div v-if="!isLoading && !error" class="max-w-lg mx-auto p-6 bg-card rounded-lg border animate-fade-in-up">
          <div class="space-y-4">
            <div class="text-center border-b pb-4">
              <h3 class="text-xl font-semibold text-text-dark">Detalles de tu suscripción</h3>
            </div>
            
            <div class="space-y-3">
              <div class="flex justify-between items-center">
                <span class="text-muted-foreground">Plan:</span>
                <span class="font-semibold text-text-dark">{{ subscriptionData.plan }}</span>
              </div>
              
              <div class="flex justify-between items-center">
                <span class="text-muted-foreground">Duración:</span>
                <span class="font-semibold text-text-dark">{{ subscriptionData.duration }}</span>
              </div>

               <div class="flex justify-between items-center">
                <span class="text-muted-foreground">Descripción:</span>
                <span class="font-semibold text-text-dark">{{ subscriptionData.description }}</span>
              </div>
              
              <div class="flex justify-between items-center">
                <span class="text-muted-foreground">Precio:</span>
                <span class="font-semibold text-primary text-lg">{{ subscriptionData.price }}</span>
              </div>

              <div class="flex justify-between items-center">
                <span class="text-muted-foreground">Inicio:</span>
                <span class="font-semibold text-text-dark">{{ subscriptionData.startDate }}</span>
              </div>

              <div class="flex justify-between items-center">
                <span class="text-muted-foreground">Próxima renovación:</span>
                <span class="font-semibold text-text-dark">{{ subscriptionData.endDate }}</span>
              </div>
                
              <div class="border-t pt-3 space-y-2"> 
              </div>
            </div>
          </div>
        </div>

        <!-- Special Notice -->
        <div class="p-6 bg-gradient-to-r from-secondary/30 to-success/20 border-secondary/40 rounded-lg border animate-fade-in-up">
          <div class="flex items-center gap-3 justify-center">
            <svg class="w-6 h-6 text-accent flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
            </svg>
            <p class="text-lg font-medium text-text-dark text-center">
              Tus libros serán entregados directamente en la puerta de tu casa.
            </p>
          </div>
        </div>

        <!-- Main Action Button -->
        <div class="pt-4 animate-fade-in-up">
          <button 
            @click="goToHome"
            class="bg-primary hover:bg-primary/90 text-primary-foreground px-8 py-3 text-lg font-semibold shadow-lg hover:shadow-xl transition-all duration-300 rounded-md inline-flex items-center gap-2"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
            </svg>
            Ir a inicio
          </button>
        </div>


      </div>
    </div>
  </div>
