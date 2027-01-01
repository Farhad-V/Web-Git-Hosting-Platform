import { Fragment, type ReactNode } from 'react'
import { useQuery, useQueryClient } from '@tanstack/react-query'
import axios from 'axios'
import {
  getCurrentUser,
  login as loginRequest,
  logout as logoutRequest,
  register as registerRequest,
} from '../../services/auth-service'
import type {
  LoginCredentials,
  RegisterCredentials,
  User,
} from '../../types/auth'
import {
  AuthContext,
  type AuthContextValue,
} from './auth-context'

const currentUserQueryKey =
  ['auth', 'user'] as const

interface AuthProviderProps {
  children: ReactNode
}

export function AuthProvider({
  children,
}: AuthProviderProps) {
  const queryClient = useQueryClient()

  // All non-auth data belongs to the identity that fetched it, including
  // public metadata that can become private. Abort pending cache updates
  // before making a different identity visible to the application.
  async function clearIdentityData(): Promise<void> {
    const filter = { predicate: (query: { queryKey: readonly unknown[] }) => query.queryKey[0] !== 'auth' }
    await queryClient.cancelQueries(filter)
    queryClient.removeQueries(filter)
  }

  async function reconcileIdentity(nextUser: User | null): Promise<User | null> {
    const previous = queryClient.getQueryData<User | null>(currentUserQueryKey)
    if (previous?.id !== nextUser?.id) {
      await clearIdentityData()
    }
    return nextUser
  }

  const currentUserQuery = useQuery({
    queryKey: currentUserQueryKey,

    queryFn: async (): Promise<User | null> => {
      try {
        const response =
          await getCurrentUser()

        return reconcileIdentity(response.user)
      } catch (error) {
        if (
          axios.isAxiosError(error)
          && error.response?.status === 401
        ) {
          return reconcileIdentity(null)
        }

        throw error
      }
    },

    retry: false,
  })

  async function login(
    credentials: LoginCredentials,
  ): Promise<void> {
    const response =
      await loginRequest(credentials)

    await reconcileIdentity(response.user)
    queryClient.setQueryData(
      currentUserQueryKey,
      response.user,
    )
  }

  async function register(
    credentials: RegisterCredentials,
  ): Promise<void> {
    const response =
      await registerRequest(credentials)

    await reconcileIdentity(response.user)
    queryClient.setQueryData(
      currentUserQueryKey,
      response.user,
    )
  }

  async function logout(): Promise<void> {
    try {
      await logoutRequest()
    } finally {
      await clearIdentityData()
      queryClient.setQueryData(
        currentUserQueryKey,
        null,
      )
    }
  }

  const user =
    currentUserQuery.data
    ?? null

  const value: AuthContextValue = {
    user,

    isAuthenticated:
      user !== null,

    isLoading:
      currentUserQuery.isPending,

    login,
    register,
    logout,
  }

  return (
    <AuthContext.Provider value={value}>
      <Fragment key={user?.id ?? 'guest'}>{children}</Fragment>
    </AuthContext.Provider>
  )
}
