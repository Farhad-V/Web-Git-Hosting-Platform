import { AlertCircle, LoaderCircle } from 'lucide-react'
import { getApiErrorMessage } from '../../lib/api-errors'

export function LoadingState({ message }: { message: string }) {
  return (
    <div className="flex min-h-40 items-center justify-center gap-3 p-6 text-sm text-[var(--muted)]">
      <LoaderCircle aria-hidden="true" className="size-5 animate-spin text-[var(--accent)]" />
      {message}
    </div>
  )
}

export function ErrorState({ error, fallback }: { error: unknown; fallback: string }) {
  return (
    <div className="flex min-h-40 flex-col items-center justify-center p-6 text-center">
      <span className="grid size-10 place-items-center rounded-lg bg-red-500/10 text-[var(--red)]">
        <AlertCircle aria-hidden="true" className="size-5" />
      </span>
      <p className="mt-3 max-w-md text-sm leading-6 text-[var(--red)]">
        {getApiErrorMessage(error, fallback)}
      </p>
    </div>
  )
}

export function EmptyState({ message }: { message: string }) {
  return (
    <div className="flex min-h-40 items-center justify-center p-6 text-center text-sm text-[var(--muted)]">
      {message}
    </div>
  )
}
