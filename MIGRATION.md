# Next.js Migration Instructions

## Steps to Complete Migration:

### 1. Backup Current Project
```bash
# Create a backup of your current working project
cp -r . ../portfolio-vite-backup
```

### 2. Replace Configuration Files
```bash
# Replace package.json
mv package-next.json package.json

# Replace tsconfig.json
mv tsconfig-next.json tsconfig.json
```

### 3. Install Dependencies
```bash
npm install
```

### 4. Move Components (Already Done)
- All components in `src/components/` work as-is
- UI components in `src/components/ui/` work as-is
- Hooks in `src/hooks/` work as-is
- Utils in `src/lib/` work as-is

### 5. Update Component Imports (if needed)
- Change any `import { useNavigate } from 'react-router-dom'` to `import { useRouter } from 'next/navigation'`
- Change `navigate('/')` to `router.push('/')`

### 6. Run Development Server
```bash
npm run dev
```

### 7. Build for Production
```bash
npm run build
npm start
```

## What's Changed:

✅ **Routing**: React Router → Next.js App Router
✅ **Metadata**: HTML meta tags → Next.js Metadata API
✅ **Images**: `<img>` → Next.js `<Image>` (in 404 page)
✅ **Structure**: `src/pages/` → `app/` directory
✅ **Build**: Vite → Next.js

## What Stays the Same:

✅ All your components
✅ All your styles (Tailwind CSS)
✅ All your UI components (shadcn)
✅ All your hooks
✅ All your utilities

## Benefits of Next.js:

- ✅ Better SEO with server-side rendering
- ✅ Automatic code splitting
- ✅ Built-in image optimization
- ✅ API routes capability
- ✅ Better performance
- ✅ Easier deployment on Vercel

## Note:
Your old Vite setup is still intact. The new Next.js files are in the `app/` directory.
You can test Next.js first before fully switching.
