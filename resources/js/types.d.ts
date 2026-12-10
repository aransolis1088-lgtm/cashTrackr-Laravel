import '@inertiajs/core'

declare module '@inertiajs/core' {
    interface PageProps {
        flash?: {
            success?: string

        },
        user: {
            user: {
                id: number
                name: string
                email: string
            },
            subscribed: boolean,
            plan: string | null
        }
    }
}