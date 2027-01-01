import { QueryClient, QueryClientProvider } from '@tanstack/react-query'
import { act, render, screen, waitFor } from '@testing-library/react'
import { AxiosError } from 'axios'
import { beforeEach, describe, expect, it, vi } from 'vitest'
import { getCurrentUser } from '../../services/auth-service'
import { AuthProvider } from './AuthProvider'
import { useAuth } from './auth-context'
import type { User } from '../../types/auth'

vi.mock('../../services/auth-service', () => ({
  getCurrentUser: vi.fn(),
  login: vi.fn(),
  logout: vi.fn(),
  register: vi.fn(),
}))

const user: User = { id: 1, name: 'Owner', username: 'owner', email: 'owner@example.test', email_verified_at: null, created_at: null, updated_at: null }

function Identity() {
  const { user } = useAuth()
  return <p>{user?.name ?? 'Guest'}</p>
}

describe('AuthProvider identity boundaries', () => {
  beforeEach(() => vi.resetAllMocks())

  it('removes private cached data on server-side session replacement', async () => {
    const client = new QueryClient({ defaultOptions: { queries: { retry: false } } })
    vi.mocked(getCurrentUser).mockResolvedValueOnce({ user })
    render(<QueryClientProvider client={client}><AuthProvider><Identity /></AuthProvider></QueryClientProvider>)
    await screen.findByText('Owner')
    client.setQueryData(['repository', 7], { content: 'private fixture' })
    vi.mocked(getCurrentUser).mockResolvedValueOnce({ user: { ...user, id: 2, name: 'Other' } })
    await act(async () => { await client.invalidateQueries({ queryKey: ['auth', 'user'] }) })
    await screen.findByText('Other')
    expect(client.getQueryData(['repository', 7])).toBeUndefined()
  })

  it('removes private data when a session expires', async () => {
    const client = new QueryClient({ defaultOptions: { queries: { retry: false } } })
    vi.mocked(getCurrentUser).mockResolvedValueOnce({ user })
    render(<QueryClientProvider client={client}><AuthProvider><Identity /></AuthProvider></QueryClientProvider>)
    await screen.findByText('Owner')
    client.setQueryData(['repository', 7], { content: 'private fixture' })
    vi.mocked(getCurrentUser).mockRejectedValueOnce(Object.assign(new AxiosError('Expired'), { response: { status: 401 } }))
    await act(async () => { await client.invalidateQueries({ queryKey: ['auth', 'user'] }) })
    await waitFor(() => expect(screen.getByText('Guest')).toBeInTheDocument())
    expect(client.getQueryData(['repository', 7])).toBeUndefined()
  })
})
