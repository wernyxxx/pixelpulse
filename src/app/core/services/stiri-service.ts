import { Service, inject, signal, computed } from '@angular/core';
import { HttpClient } from '@angular/common/http';
import { Stire } from '../models/stire';

@Service()
export class StiriService {
  private readonly http = inject(HttpClient);
  private readonly url = '/api/stiri';

  readonly stiri = signal<Stire[]>([]);
  readonly seIncarca = signal(true);
  readonly eroare = signal<string | null>(null);

  // primele 6 știri — pentru pagina de start
  readonly recente = computed(() => this.stiri().slice(0, 6));

  readonly top = signal<Stire[]>([]);
  readonly topSeIncarca = signal(true);
  readonly topEroare = signal<string | null>(null);

  constructor() {
    this.incarca();
    this.http.get<Stire[]>(this.url + '/top').subscribe({
      next: lista => {
        this.top.set(lista);
        this.topSeIncarca.set(false);
      },
      error: () => {
        this.topEroare.set('Nu am putut încărca topul știrilor.');
        this.topSeIncarca.set(false);
      },
    });
  }

  private incarca(): void {
    this.http.get<Stire[]>(this.url).subscribe({
      next: lista => {
        this.stiri.set(lista);
        this.seIncarca.set(false);
      },
      error: () => {
        this.eroare.set('Nu am putut încărca știrile.');
        this.seIncarca.set(false);
      },
    });
  }
}
