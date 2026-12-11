import { Component, computed, inject, signal } from '@angular/core';
import { HttpClient, HttpErrorResponse } from '@angular/common/http';

@Component({
  imports: [],
  selector: 'app-newsletter',
  styleUrl: './newsletter.css',
  templateUrl: './newsletter.html',
})
export class Newsletter {
  private readonly http = inject(HttpClient);
  protected readonly email = signal('');
  protected readonly emailAbonat = signal<string | null>(null);
  protected readonly seTrimite = signal(false);
  protected readonly eroare = signal<string | null>(null);
  protected readonly valid = computed(() => /^\S+@\S+\.\S+$/.test(this.email().trim()));

  actualizeaza(event: Event): void {
    this.email.set((event.target as HTMLInputElement).value);
    this.eroare.set(null);
  }

  trimite(event: Event): void {
    event.preventDefault();
    if (!this.valid() || this.seTrimite()) return;

    this.seTrimite.set(true);
    this.eroare.set(null);
    this.http.post<{ email: string }>('/api/newsletter', { email: this.email().trim() }).subscribe({
      next: raspuns => {
        this.emailAbonat.set(raspuns.email);
        this.seTrimite.set(false);
      },
      error: (raspuns: HttpErrorResponse) => {
        this.eroare.set(
          raspuns.status === 409 ? 'Această adresă este deja abonată.'
          : raspuns.status === 422 ? 'Introdu o adresă de e-mail validă.'
          : 'Abonarea nu a reușit. Încearcă din nou.',
        );
        this.seTrimite.set(false);
      },
    });
  }
}
